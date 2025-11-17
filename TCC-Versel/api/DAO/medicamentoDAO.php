<?php

include_once __DIR__ . '/../config/Conexao.php';
include_once __DIR__ . '/../Model/medicamento.php';

class medicamentoDAO
{
    private $conexao;

    public function __construct()
    {
        $this->conexao = Conexao::getConexao();
    }

    public function cadastrarMedicamento()
    {
        $Medicamento = new medicamento($_POST);
        $stmt = $this->conexao->prepare(
            'INSERT INTO medicamento (Tipo, Nome, DosePadrao, Unidade, ReferenciaPeso) 
             VALUES (:Tipo, :Nome, :DosePadrao, :Unidade, :ReferenciaPeso)'
        );
        $stmt->bindValue(":Tipo", $Medicamento->getTipo());
        $stmt->bindValue(":Nome", $Medicamento->getNome());
        $stmt->bindValue(":DosePadrao", $Medicamento->getDosePadrao());
        $stmt->bindValue(":Unidade", $Medicamento->getUnidade());
        $stmt->bindValue(":ReferenciaPeso", $Medicamento->getReferenciaPeso());

        if ($stmt->execute()) {
            header("Location: ../View/listarMedicamento.php");
            exit;
        } else {
            print_r($stmt->errorInfo());
            exit;
        }
    }

    public function listarTodosMedicamentos()
    {
        $sql = "SELECT * FROM medicamento ORDER BY Nome ASC";
        $stmt = $this->conexao->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function listarNomesMedicamentos()
    {
        $sql = "SELECT IdMedicamento, Nome 
                FROM medicamento 
                ORDER BY Nome ASC";
        
        $stmt = $this->conexao->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function atualizarMedicamento()
    {
        $Medicamento = new medicamento($_POST);
        $stmt = $this->conexao->prepare(
            'UPDATE medicamento 
             SET Tipo = :Tipo, Nome = :Nome, DosePadrao = :DosePadrao, Unidade = :Unidade, ReferenciaPeso = :ReferenciaPeso
             WHERE IdMedicamento = :IdMedicamento'
        );
        $stmt->bindValue(":Tipo", $Medicamento->getTipo());
        $stmt->bindValue(":Nome", $Medicamento->getNome());
        $stmt->bindValue(":DosePadrao", $Medicamento->getDosePadrao());
        $stmt->bindValue(":Unidade", $Medicamento->getUnidade());
        $stmt->bindValue(":ReferenciaPeso", $Medicamento->getReferenciaPeso());
        $stmt->bindValue(":IdMedicamento", $Medicamento->getIdMedicamento());

        if ($stmt->execute()) {
            header("Location: ../View/listarMedicamento.php");
            exit;
        } else {
            print_r($stmt->errorInfo());
            exit;
        }
    }

    public function buscarMedicamentoPorId($id)
    {
        $sql = "SELECT IdMedicamento, Tipo, Nome, DosePadrao, Unidade, ReferenciaPeso 
                FROM medicamento 
                WHERE IdMedicamento = :id";

        $stmt = $this->conexao->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}