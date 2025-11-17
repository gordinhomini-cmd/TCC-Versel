<?php

include_once __DIR__ . '/../config/Conexao.php';
include_once __DIR__ . '/../Model/receita.php';

class receitaDAO
{
    private $conexao;

    public function __construct()
    {
        $this->conexao = Conexao::getConexao();
    }

    public function cadastrarReceita()
    {
        $Receita = new receita($_POST);
        $stmt = $this->conexao->prepare(
            'INSERT INTO receitas (IdPropriedade, TipoReceita, Valor, Data, Descricao) 
             VALUES (:IdPropriedade, :TipoReceita, :Valor, :Data, :Descricao)'
        );
        $stmt->bindValue(":IdPropriedade", $Receita->getIdPropriedade());
        $stmt->bindValue(":TipoReceita", $Receita->getTipoReceita());
        $stmt->bindValue(":Valor", $Receita->getValor());
        $stmt->bindValue(":Data", $Receita->getData());
        $stmt->bindValue(":Descricao", $Receita->getDescricao());

        if ($stmt->execute()) {
            header("Location: ../View/listarReceitas.php");
            exit;
        } else {
            print_r($stmt->errorInfo());
            exit;
        }
    }

    public function listarTodasReceitas($filtros = [])
    {
        $sql = "SELECT r.IdReceita, p.Nome AS NomePropriedade, r.TipoReceita, r.Valor, r.Data, r.Descricao
                FROM receitas r
                JOIN propriedade p ON r.IdPropriedade = p.IdPropriedade";

        $whereConditions = [];
        $params = [];

        if (!empty($filtros['tipo'])) {
            $whereConditions[] = "r.TipoReceita = :tipo";
            $params[':tipo'] = $filtros['tipo'];
        }
        if (!empty($filtros['data_inicio'])) {
            $whereConditions[] = "r.Data >= :data_inicio";
            $params[':data_inicio'] = $filtros['data_inicio'];
        }
        if (!empty($filtros['data_fim'])) {
            $whereConditions[] = "r.Data <= :data_fim";
            $params[':data_fim'] = $filtros['data_fim'];
        }

        if (count($whereConditions) > 0) {
            $sql .= " WHERE " . implode(' AND ', $whereConditions);
        }

        $sql .= " ORDER BY r.Data DESC";

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarReceitaPorId($id)
    {
        $sql = "SELECT * FROM receitas WHERE IdReceita = :id";
        $stmt = $this->conexao->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizarReceita()
    {
        $Receita = new receita($_POST);
        $stmt = $this->conexao->prepare(
            'UPDATE receitas 
             SET IdPropriedade = :IdPropriedade, TipoReceita = :TipoReceita, Valor = :Valor, Data = :Data, Descricao = :Descricao
             WHERE IdReceita = :IdReceita'
        );
        $stmt->bindValue(":IdPropriedade", $Receita->getIdPropriedade());
        $stmt->bindValue(":TipoReceita", $Receita->getTipoReceita());
        $stmt->bindValue(":Valor", $Receita->getValor());
        $stmt->bindValue(":Data", $Receita->getData());
        $stmt->bindValue(":Descricao", $Receita->getDescricao());
        $stmt->bindValue(":IdReceita", $Receita->getIdReceita());

        if ($stmt->execute()) {
            header("Location: ../View/listarReceitas.php");
            exit;
        } else {
            print_r($stmt->errorInfo());
            exit;
        }
    }

    public function excluirReceita($id)
    {
        $stmt = $this->conexao->prepare('DELETE FROM receitas WHERE IdReceita = :id');
        $stmt->bindValue(':id', $id);
        
        if ($stmt->execute()) {
            header("Location: ../View/listarReceitas.php");
            exit;
        } else {
            print_r($stmt->errorInfo());
            exit;
        }
    }
}

