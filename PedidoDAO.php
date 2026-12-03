<?php
require_once "Conexão.php";

class PedidoDAO{
    // cria um atributo private da conexão
    private $conexao;

    // no método construtor, fazemos a conexão com o banco
    public function __construct(){
        $banco = new Conexao();
        $this->conexao = $banco->conectar();
    }
    // método de cadastro no banco de dados
    public function cadastrar($idProduto, $quantidade){
        // cria o comando insert no banco
        $sql_insert = "INSERT INTO pedidos
        (produto_id, quantidade)
        VALUES (:idProduto, :quantidade)";

        // prepara a execução do comando SQL
        $comando_insert = $this->conexao->prepare($sql_insert);

        // executa o comando passando os valores
        $comando_insert->execute([
            "idProduto" => $idProduto,
            "quantidade" => $quantidade
        ]);
    }
}

?>