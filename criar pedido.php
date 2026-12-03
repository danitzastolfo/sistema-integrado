<?php
require_once "ProdutoDAO.php";

$produtoDAO = new ProdutoDAO();
$array_produtos = $produtoDAO->listar();

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>cadastrar pedido</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Cadastrar pedido</h1>
    <form action="salvar pedido.php" method="post">
        <label>Selecione o produto</label>
        <select name="produto-id" id="">
            <option value="" selected disabled>Selecione...</option>
            <?php

                foreach ($array_produtos as $produto){
            ?>
            <option value="<?= $produto["id"] ?>">
                <?= $produto["nome"] ?>
            </option>
            <?php
                }

            ?>
        </select><br>

        <label>Quantidade:</label>
        <input type="number" name="quantidade"><br><br>

        <button type="submit">ENVIAR</button>
    </form><br>
    <a href="index.php">Voltar à listagem</a>
</body>
</html>