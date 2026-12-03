<?php
require_once "ProdutoDAO.php";
$nome = $_POST["nome"];
$preco = $_POST["preco"];
$quantidade = $_POST["quantidade"];

if (empty ($nome) || $preco < 0 || $quantidade < 0){
    exit("Dados inválidos");
}

// cria um objeto do produtodao

$produtoDAO = new ProdutoDAO();

// chamar o método cadastrar para fazer INSERT

$produtoDAO->cadastrar($nome, $preco, $quantidade);

header("Location: cadastrar.php");
exit;

?>