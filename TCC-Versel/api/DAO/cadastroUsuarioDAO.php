<?php

include_once __DIR__ . '/../config/Conexao.php';
include_once __DIR__ . '/../Model/usuario.php';

class cadastroUsuarioDAO
{

    private $conexao;

    public function __construct()
    {
        $this->conexao = Conexao::getConexao();
    }

    public function cadastrar()
    {
        $Usuario = new usuario($_POST);
        $stmt = $this->conexao->prepare('insert into usuario (Usuario, Senha, Nome) values (:Usuario, :Senha, :Nome)');
        $stmt->bindValue("Usuario", $Usuario->getUsuario());
        $stmt->bindValue("Senha", $Usuario->getSenha());
        $stmt->bindValue("Nome", $Usuario->getNome());
        if ($stmt->execute()) {
            header("Location: ../View/index.php");
            exit;
        } else {
            print_r($stmt->errorInfo());
            exit;
        }
    }


    public function buscarNomePorId($id)
    {
        $stmt = $this->conexao->prepare('SELECT nome FROM usuario WHERE id = :id');
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        $linha = $stmt->fetch(PDO::FETCH_ASSOC);
        return $linha ? $linha['nome'] : '';
    }
}
