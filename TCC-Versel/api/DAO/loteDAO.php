<?php

include_once __DIR__ . '/../config/Conexao.php';
include_once __DIR__ . '/../Model/lote.php';

class loteDAO
{
    private $conexao;

    public function __construct()
    {
        $this->conexao = Conexao::getConexao();
    }

    public function cadastrarLote()
    {
        $this->conexao->beginTransaction();

        try {
            $Lote = new lote($_POST);

            // 1. Cadastra o lote
            $stmt = $this->conexao->prepare('INSERT INTO lote (IdPropriedade, Nome, Status) VALUES (:IdPropriedade, :Nome, :Status)');
            $stmt->bindValue(":IdPropriedade", $Lote->getIdPropriedade());
            $stmt->bindValue(":Nome", $Lote->getNome());
            $stmt->bindValue(":Status", $Lote->getStatus());
            $stmt->execute();

            $idLoteGerado = $this->conexao->lastInsertId();

            // 2. Cadastra os medicamentos do lote (se houver)
            if (!empty($_POST['idMedicamentos'])) {
                $stmtMed = $this->conexao->prepare(
                    'INSERT INTO lote_medicamento (IdLote, IdMedicamento, Dose) 
                     VALUES (:IdLote, :IdMedicamento, :Dose)'
                );

                $doses = $_POST['doses'] ?? [];

                foreach ($_POST['idMedicamentos'] as $index => $idMedicamento) {
                    if (!empty($idMedicamento)) {
                        $doseAplicada = $doses[$index] ?? '';

                        $stmtMed->bindValue(":IdLote", $idLoteGerado);
                        $stmtMed->bindValue(":IdMedicamento", $idMedicamento);
                        $stmtMed->bindValue(":Dose", $doseAplicada);
                        $stmtMed->execute();
                    }
                }
            }

            $this->conexao->commit();
            header("Location: ../View/listarLotes.php");
            exit;
        } catch (Exception $e) {
            $this->conexao->rollBack();
            print_r($e->getMessage());
            exit;
        }
    }

    public function listarTodosLotes($filtros = [])
    {
        $sql = "SELECT l.IdLote, p.Nome AS NomeFazenda, l.Nome AS NomeLote, l.Status, l.DataCadastro, 
            COUNT(CASE WHEN a.Status = 'Ativo' THEN 1 END) AS QuantidadeAnimais,
            COUNT(a.IdAnimal) AS TotalAnimaisHistorico
            FROM lote l
            JOIN propriedade p ON l.IdPropriedade = p.IdPropriedade
            LEFT JOIN animal a ON l.IdLote = a.IdLote";

        // Arrays para construir o SQL dinâmico
        $whereConditions = [];
        $params = [];

        // Aplica os filtros se eles existirem
        if (!empty($filtros['nome'])) {
            $whereConditions[] = "l.Nome LIKE :nome";
            $params[':nome'] = '%' . $filtros['nome'] . '%';
        }
        if (!empty($filtros['status'])) {
            $whereConditions[] = "l.Status = :status";
            $params[':status'] = $filtros['status'];
        }
        if (!empty($filtros['data_inicio'])) {
            $whereConditions[] = "l.DataCadastro >= :data_inicio";
            $params[':data_inicio'] = $filtros['data_inicio'];
        }
        if (!empty($filtros['data_fim'])) {
            $whereConditions[] = "l.DataCadastro <= :data_fim";
            $params[':data_fim'] = $filtros['data_fim'] . ' 23:59:59';
        }

        // Monta o SQL
        if (count($whereConditions) > 0) {
            $sql .= " WHERE " . implode(' AND ', $whereConditions);
        }

        // Adiciona o GROUP BY e ORDER BY
        $sql .= " GROUP BY l.IdLote, p.Nome, l.Nome, l.Status, l.DataCadastro";
        $sql .= " ORDER BY l.IdLote DESC";

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarLotePorId($id)
    {
        $sql = "SELECT IdLote, IdPropriedade, Nome, Status, DataCadastro
                FROM lote 
                WHERE IdLote = :id";

        $stmt = $this->conexao->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizarLote()
    {
        $this->conexao->beginTransaction();

        try {
            $Lote = new lote($_POST);
            $Lote->setIdLote($_POST['IdLote']);

            // 1. Atualiza o lote
            $sql = "UPDATE lote SET Nome = :Nome, Status = :Status
                    WHERE IdLote = :IdLote AND IdPropriedade = :IdPropriedade";

            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":Nome", $Lote->getNome());
            $stmt->bindValue(":Status", $Lote->getStatus());
            $stmt->bindValue(":IdLote", $Lote->getIdLote());
            $stmt->bindValue(":IdPropriedade", $Lote->getIdPropriedade());
            $stmt->execute();

            // 2. Atualiza o status de todos os animais vinculados a este lote
            // EXCETO aqueles que estão mortos
            $sqlAnimais = "UPDATE animal SET Status = :Status 
                          WHERE IdLote = :IdLote AND Status != 'Morto(a)'";
            $stmtAnimais = $this->conexao->prepare($sqlAnimais);
            $stmtAnimais->bindValue(":Status", $Lote->getStatus());
            $stmtAnimais->bindValue(":IdLote", $Lote->getIdLote());
            $stmtAnimais->execute();

            $this->conexao->commit();
            header("Location: ../View/listarLotes.php");
            exit;
        } catch (Exception $e) {
            $this->conexao->rollBack();
            print_r($e->getMessage());
            exit;
        }
    }

    public function listarNomesLotes()
    {
        // Busca apenas lotes para o filtro
        $sql = "SELECT IdLote, Nome 
                FROM lote 
                ORDER BY Nome ASC";

        $stmt = $this->conexao->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function listarNomesLotesAtivos()
    {
        // Busca apenas lotes Ativos para o filtro
        $sql = "SELECT IdLote, Nome 
                FROM lote 
                WHERE Status = 'Ativo'
                ORDER BY Nome ASC";

        $stmt = $this->conexao->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
