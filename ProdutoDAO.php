<?php
require_once "Conexão.php";

class ProdutoDAO{
    // cria um atributo private da conexão
    private $conexao;

    // no método construtor, fazemos a conexão com o banco
    public function __construct(){
        $banco = new Conexao();
        $this->conexao = $banco->conectar();
    }

    // lista todos os dados do banco
    public function listar(){
        // select no banco de dados
        $sql = "SELECT * FROM produtos";

        // chamando um método da classe PDO
        $comando = $this->conexao->query($sql);

        // retorna a listagem completa em formato de array
        return $comando->fetchAll();
    }

    // método de cadastro no banco de dados
    public function cadastrar($nome, $preco, $quantidade){
        // cria o comando insert no banco
        $sql_insert = "INSERT INTO produtos
        (nome, preco, quantidade)
        VALUES (:nome, :preco, :quantidade)";

        // prepara a execução do comando SQL
        $comando_insert = $this->conexao->prepare($sql_insert);

        // executa o comando passando os valores
        $comando_insert->execute([
            "nome" => $nome,
            "preco" => $preco,
            "quantidade" => $quantidade
        ]);
    }

    // método que seleciona id por id
    public function buscar_id($id){
        $sql = "SELECT * FROM produtos WHERE id = :id";
        $comando_id = $this->conexao->prepare($sql);

        $comando_id->execute([
            "id" => $id
        ]);

        return $comando_id->fetch();
    }

    // método de atualizar produto
    public function atualizar_produto($id, $nome, $preco, $quantidade){
        $sql = "UPDATE produtos SET nome = :nome, preco = :preco, quantidade = :quantidade 
        WHERE id = :id";
        $comando = $this->conexao->prepare($sql);

        return $comando->execute([
            "nome" => $nome,
            "preco" => $preco,
            "quantidade" => $quantidade,
            "id" => $id
        ]);
    }

    // método de exclusão
    public function excluir($id){
        $sql = "DELETE FROM produtos WHERE id = :id";
        $comando = $this->conexao->prepare($sql);
        $comando->execute([
            "id" => $id
        ]);
    }
}

?>