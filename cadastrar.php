<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>cadastro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Cadastrar produto</h1>

    <form action="salvar.php" method="post">
        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" required><br><br>

        <label for="preco">Preço: R$ </label>
        <input type="number" step="0.01" name="preco" id="preco" required><br><br>

        <label for="quantidade">Quantidade:</label>
        <input type="number" name="quantidade" id="quantidade" required><br><br>

        <button type="submit">ENVIAR</button><br><br>
    </form>

    <a href="index.php">Página de listagem</a>
</body>
</html>