<?php
class Conexao{
    // ip do banco de dados
    private string $servidor = "localhost";
    // nome da database
    private string $banco = "aula_pdo";
    // usuário para fazer login
    private string $usuario = "root";
    // senha para fazer login
    private string $senha = "";

    // método de conexão
    public function conectar(){
        // configuração padrão de banco mysql/mariadb
        $dns = "mysql:host=$this->servidor;
        dbname=$this->banco;
        charset=utf8mb4";

        // criando objeto da classe PDO
        $conexao = new PDO($dns, 
        $this->usuario, 
        $this->senha, 
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

    // retorna o objeto da conexão
    return $conexao;
    }
}

?>