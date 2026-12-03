<?php
require_once "UsuárioDAO.php";

$email_digitado = $_POST["email"];
$senha_digitada = $_POST["senha"];

if (!$email_digitado || !$senha_digitada){
    exit("Campos obrigatórios.");
}

$usuarioDAO = new UsuarioDAO();
$usuario = $usuarioDAO->buscar_email($email_digitado);

if ($usuario && $usuario["senha"] == $senha_digitada){
    session_start(); // inicia a sessão

    $_SESSION["id"] = $usuario["id"];
    $_SESSION["nome"] = $usuario["nome"];

    header("Location: index.php");
    exit;
}else {
    echo "Usuário ou senha incorretos.";
}
?>