<?php
// Classe reponsável pela  conexão com o banco
class Database {
    // Endereço do servidor MySql
    private string $host = "localhost";
    // Nome do Banco de Dados
    private int $porta = "3307";

    private string $banco = "devbase";
    //Usuário do Banco de Dados
    private string $usuario = "root";
    // Senha do Banco de Dados
    private string $senha = "";
    // Conjunto de caracteres
    private string $charset = "utf8mb4";

    // Método responsável por criar conexão
    public function conectar(): PDO{
        // Monta a conexão
        $dsn = "mysql:host={$this->host};"
        . "port={$this->porta};"
        . "dbname = {$this->banco};"
        . "charset={$this->charset}";

        // Configurar o PDO
        $opcoes=[
            // Transforma erros em SQL em exceções
            PDO::ATTR_ERRMODE =>
                PDO:: ERRMODE_EXCEPTION,
            //   Retorna registro como arrays associativos
            PDO:: ATTR_DEFAULT_FETCH_MODE =>
                PDO::FETCH_ASSOC,
            // Utiliza statements nativos
            PDO::ATTR_EMULATE_PREPARES => false
        ];
        // Cria e retorna a conexão
        return new PDO(
            $dsn,
            $this->usuario,
            $this->senha,
            $opcoes
        );
    }
}