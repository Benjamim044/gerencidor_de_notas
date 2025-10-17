<?php
$arquivo = "notas.txt";

// Exibir notas salvas
if (isset($_GET['ver'])) {
    echo "<link rel='stylesheet' href='style.css'>";
    echo "<div class='table-container'>";
    echo "<h2>📚 Notas dos Alunos</h2>";

    if (file_exists($arquivo) && filesize($arquivo) > 0) {
        $linhas = file($arquivo, FILE_IGNORE_NEW_LINES);
        echo "<table>";
        echo "<tr><th>Data</th><th>Aluno</th><th>Nota</th></tr>";

        foreach ($linhas as $linha) {
            $partes = explode('|', $linha);
            $data = trim(str_replace('Data:', '', $partes[0] ?? ''));
            $aluno = trim(str_replace('Aluno:', '', $partes[1] ?? ''));
            $nota = trim(str_replace('Nota:', '', $partes[2] ?? ''));

            echo "<tr>
                    <td>$data</td>
                    <td>$aluno</td>
                    <td>$nota</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Nenhuma nota registrada ainda.</p>";
    }

    echo "<div class='link'><a href='index.php'>⬅ Voltar</a></div>";
    echo "</div>";
    exit;
}

// Salvar nota nova
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = trim($_POST['data']);
    $aluno = trim($_POST['aluno']);
    $nota = trim($_POST['nota']);

    $linha = "Data: $data | Aluno: $aluno | Nota: $nota" . PHP_EOL;
    file_put_contents($arquivo, $linha, FILE_APPEND);

    echo "<link rel='stylesheet' href='style.css'>";
    echo "<div class='container'>";
    echo "<h2>✅ Nota registrada com sucesso!</h2>";
    echo "<div class='link'><a href='index.php'>⬅ Voltar</a> | <a href='salvar.php?ver=1'>📖 Ver todas as notas</a></div>";
    echo "</div>";
    exit;
}

// Redirecionar se acessarem diretamente
header("Location: index.php");
exit;
?>
