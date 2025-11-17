<?php

include_once __DIR__ . '/../config/Conexao.php';
include_once __DIR__ . '/../Model/gasto.php';

class gastoDAO
{
    private $conexao;

    public function __construct()
    {
        $this->conexao = Conexao::getConexao();
    }

    public function cadastrarGasto()
    {
        $Gasto = new gasto($_POST);
        $stmt = $this->conexao->prepare(
            'INSERT INTO gastos (IdPropriedade, TipoGasto, Valor, Data, Descricao) 
             VALUES (:IdPropriedade, :TipoGasto, :Valor, :Data, :Descricao)'
        );
        $stmt->bindValue(":IdPropriedade", $Gasto->getIdPropriedade());
        $stmt->bindValue(":TipoGasto", $Gasto->getTipoGasto());
        $stmt->bindValue(":Valor", $Gasto->getValor());
        $stmt->bindValue(":Data", $Gasto->getData());
        $stmt->bindValue(":Descricao", $Gasto->getDescricao());

        if ($stmt->execute()) {
            header("Location: ../View/listarGastos.php");
            exit;
        } else {
            print_r($stmt->errorInfo());
            exit;
        }
    }

    public function listarTodosGastos($filtros = [])
    {
        $sql = "SELECT g.IdGasto, p.Nome AS NomePropriedade, g.TipoGasto, g.Valor, g.Data, g.Descricao
                FROM gastos g
                JOIN propriedade p ON g.IdPropriedade = p.IdPropriedade";

        $whereConditions = [];
        $params = [];

        if (!empty($filtros['tipo'])) {
            $whereConditions[] = "g.TipoGasto = :tipo";
            $params[':tipo'] = $filtros['tipo'];
        }
        if (!empty($filtros['data_inicio'])) {
            $whereConditions[] = "g.Data >= :data_inicio";
            $params[':data_inicio'] = $filtros['data_inicio'];
        }
        if (!empty($filtros['data_fim'])) {
            $whereConditions[] = "g.Data <= :data_fim";
            $params[':data_fim'] = $filtros['data_fim'];
        }

        if (count($whereConditions) > 0) {
            $sql .= " WHERE " . implode(' AND ', $whereConditions);
        }

        $sql .= " ORDER BY g.Data DESC";

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarGastoPorId($id)
    {
        $sql = "SELECT * FROM gastos WHERE IdGasto = :id";
        $stmt = $this->conexao->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizarGasto()
    {
        $Gasto = new gasto($_POST);
        $stmt = $this->conexao->prepare(
            'UPDATE gastos 
             SET IdPropriedade = :IdPropriedade, TipoGasto = :TipoGasto, Valor = :Valor, Data = :Data, Descricao = :Descricao
             WHERE IdGasto = :IdGasto'
        );
        $stmt->bindValue(":IdPropriedade", $Gasto->getIdPropriedade());
        $stmt->bindValue(":TipoGasto", $Gasto->getTipoGasto());
        $stmt->bindValue(":Valor", $Gasto->getValor());
        $stmt->bindValue(":Data", $Gasto->getData());
        $stmt->bindValue(":Descricao", $Gasto->getDescricao());
        $stmt->bindValue(":IdGasto", $Gasto->getIdGasto());

        if ($stmt->execute()) {
            header("Location: ../View/listarGastos.php");
            exit;
        } else {
            print_r($stmt->errorInfo());
            exit;
        }
    }

    public function excluirGasto($id)
    {
        $stmt = $this->conexao->prepare('DELETE FROM gastos WHERE IdGasto = :id');
        $stmt->bindValue(':id', $id);
        
        if ($stmt->execute()) {
            header("Location: ../View/listarGastos.php");
            exit;
        } else {
            print_r($stmt->errorInfo());
            exit;
        }
    }
}

