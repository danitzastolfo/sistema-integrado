<?php
require_once "Conexão.php";

class UsuarioDAO{
    // cria um atributo private da conexão
    private $conexao;

    // no método construtor, fazemos a conexão com o banco
    public function __construct(){
        $banco = new Conexao();
        $this->conexao = $banco->conectar();
    }

    // método que seleciona e-mail por e-mail
    public function buscar_email($email){
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $comando_id = $this->conexao->prepare($sql);

        $comando_id->execute([
            "email" => $email
        ]);

        return $comando_id->fetch();
    }
}

?>