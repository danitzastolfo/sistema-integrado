<?php
require_once "ProdutoDAO.php";

$id_informado = $_GET["id"];

$produtoDAO = new ProdutoDAO();
$informacoes = $produtoDAO->buscar_id($id_informado);

if (!$informacoes){
    exit("Produto não encontrado.");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produto: <?= $informacoes["nome"] ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p><b>ID: </b><?= $informacoes["id"] ?></p>
    <p><b>Nome: </b><?= $informacoes["nome"] ?></p>
    <p><b>Preço: </b>R$ <?= $informacoes["preco"] ?></p>
    <p><b>Quantidade: </b><?= $informacoes["quantidade"] ?></p>
    <a href="index.php">Voltar à listagem</a>
</body>
</html>