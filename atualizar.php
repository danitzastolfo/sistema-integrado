<?php
require_once "ProdutoDAO.php";

$id = $_POST["id"];
$nome = $_POST["nome"];
$quantidade = $_POST["quantidade"];
$preco = $_POST["preco"];

$produtoDAO = new ProdutoDAO();
$produtoDAO->atualizar_produto($id, $nome, $preco, $quantidade);

header("Location: index.php");
exit;

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produto: <?= $informacoes["nome"] ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Editar produto</h1>

    <form action="atualizar.php" method="post">
        <label for="nome">Nome</label><br>
        <input type="text" name="nome" id="nome" value="<?= $informacoes["nome"] ?>" required><br><br>

        <label for="preco">Preço</label><br>
        <input type="number" step="0.01" name="preco" id="preco" value="<?= $informacoes["preco"] ?>" required><br><br>

        <label for="quantidade">Quantidade</label><br>
        <input type="number" name="quantidade" id="quantidade" value="<?= $informacoes["quantidade"] ?>" <required><br></required><br>

        <input type="hidden" name="id" value="<?= $informacoes["id"] ?>">

        <button type="submit">ATUALIZAR</button>
    </form><br><br>
    <a href="index.php">Voltar à listagem</a>
</body>
</html>