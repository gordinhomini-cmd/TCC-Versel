<?php
include_once 'ConexaoConfig.php';

class Conexao
{

    private static $conexao;
    private function __construct() {}
    public static function getConexao()
    {
        $config = new ConexaoConfig();
        if (!isset(self::$conexao)) {
            try {
                // Define o charset UTF-8 na string de conexão
                $dsn = $config->getSgbd() . ":host=" . $config->getHost() .
                    ";dbname=" . $config->getBd() . ";charset=utf8mb4";

                self::$conexao = new PDO(
                    $dsn,
                    $config->getUsuario(),
                    $config->getSenha(),
                    [
                        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4",
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                    ]
                );
            } catch (PDOException $e) {
                die("Erro na conexão com o banco de dados: " . $e->getMessage());
            }
        }

        return self::$conexao;
    }
}
