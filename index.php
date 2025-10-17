<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerenciador de Notas Escolares</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Gerenciador de Notas Escolares</h2>
    <form action="salvar.php" method="POST">
        <label>Data da Avaliação:</label>
        <input type="date" name="data" required>

        <label>Nome do Aluno:</label>
        <input type="text" name="aluno" placeholder="Digite o nome do aluno" required>

        <label>Nota (0 a 10):</label>
        <input type="number" name="nota" min="0" max="10" step="0.1" required>

        <button type="submit">Salvar Nota</button>
    </form>

    <div class="link">
        <a href="salvar.php?ver=1">📖 Ver todas as notas</a>
    </div>
</div>
</body>
</html>
