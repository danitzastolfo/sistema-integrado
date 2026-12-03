<?php
require_once "PedidoDAO.php";
$produto_id = $_POST["produto-id"];
$quantidade = $_POST["quantidade"];

if (!$produto_id || $quantidade < 0){
    exit("Alguns campos não foram preenchidos.");
}

$pedidoDAO = new PedidoDAO();
$pedidoDAO->cadastrar($produto_id, $quantidade);

header("Location: criar pedido.php");
exit;
?>