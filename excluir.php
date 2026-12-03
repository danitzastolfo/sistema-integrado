<?php
require_once "ProdutoDAO.php";

$id = $_POST["id"];

if (!$id){
    exit("O campo ID é obrigatório.");
}

$produtoDAO = new ProdutoDAO();
$produtoDAO->excluir($id);

header("Location: index.php"); // redireciona para o arquivo
exit();

?>