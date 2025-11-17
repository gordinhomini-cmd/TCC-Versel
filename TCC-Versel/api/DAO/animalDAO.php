<?php

include_once __DIR__ . '/../config/Conexao.php';
include_once __DIR__ . '/../Model/animal.php';

class animalDAO
{
    private $conexao;

    public function __construct()
    {
        $this->conexao = Conexao::getConexao();
    }

    public function cadastrarAnimal()
    {
        $this->conexao->beginTransaction();
        try {
            $Animal = new animal($_POST);

            $stmt = $this->conexao->prepare('INSERT INTO animal (IdLote, NumBrinco, Tipo, idPeso, Status) 
            VALUES (:IdLote, :NumBrinco, :Tipo, :idPeso, :Status)');
            $stmt->bindValue("IdLote", $Animal->getIdLote());
            $stmt->bindValue("NumBrinco", $Animal->getNumBrinco());
            $stmt->bindValue("Tipo", $Animal->getTipo());
            $stmt->bindValue("idPeso", $Animal->getIdPeso());
            $stmt->bindValue("Status", $Animal->getStatus());
            $stmt->execute();
            $idAnimalGerado = $this->conexao->lastInsertId();

            // 1. Busca medicamentos padrão do lote
            $stmtLoteMed = $this->conexao->prepare(
                'SELECT IdMedicamento, Dose FROM lote_medicamento WHERE IdLote = :IdLote'
            );
            $stmtLoteMed->bindValue(':IdLote', $Animal->getIdLote());
            $stmtLoteMed->execute();
            $medicamentosLote = $stmtLoteMed->fetchAll(PDO::FETCH_ASSOC);

            // 2. Aplica medicamentos padrão do lote ao animal
            if (!empty($medicamentosLote)) {
                $stmtMedLote = $this->conexao->prepare(
                    'INSERT INTO animal_medicamento (IdAnimal, IdMedicamento, Data, Dose) 
                     VALUES (:IdAnimal, :IdMedicamento, :Data, :Dose)'
                );
                $dataAtual = date('Y-m-d');

                foreach ($medicamentosLote as $medLote) {
                    $stmtMedLote->bindValue(":IdAnimal", $idAnimalGerado);
                    $stmtMedLote->bindValue(":IdMedicamento", $medLote['IdMedicamento']);
                    $stmtMedLote->bindValue(":Data", $dataAtual);
                    $stmtMedLote->bindValue(":Dose", $medLote['Dose']);
                    $stmtMedLote->execute();
                }
            }

            // 3. Adiciona medicamentos específicos do formulário (se houver)
            if (!empty($_POST['idMedicamentos'])) {
                $stmtMed = $this->conexao->prepare(
                    'INSERT INTO animal_medicamento (IdAnimal, IdMedicamento, Data, Dose) 
                     VALUES (:IdAnimal, :IdMedicamento, :Data, :Dose)'
                );

                $dataAtual = date('Y-m-d');
                $doses = $_POST['doses'] ?? [];

                foreach ($_POST['idMedicamentos'] as $index => $idMedicamento) {
                    if (!empty($idMedicamento)) {
                        $doseAplicada = $doses[$index] ?? '';

                        $stmtMed->bindValue(":IdAnimal", $idAnimalGerado);
                        $stmtMed->bindValue(":IdMedicamento", $idMedicamento);
                        $stmtMed->bindValue(":Data", $dataAtual);
                        $stmtMed->bindValue(":Dose", $doseAplicada);
                        $stmtMed->execute();
                    }
                }
            }

            $this->conexao->commit();
            header("Location: ../View/listarAnimais.php");
            exit;
        } catch (Exception $e) {
            $this->conexao->rollBack();
            print_r($e->getMessage());
            exit;
        }
    }

    public function listarTodosAnimais($filtros = [])
    {
        $sql = "SELECT a.IdAnimal, a.IdLote, l.Nome AS LoteNome, a.NumBrinco, a.Tipo, a.Status, GROUP_CONCAT(m.Nome SEPARATOR ', ') AS MedicamentosNomes
                FROM animal a
                JOIN lote l ON a.IdLote = l.IdLote
                LEFT JOIN animal_medicamento am ON a.IdAnimal = am.IdAnimal
                LEFT JOIN medicamento m ON am.IdMedicamento = m.IdMedicamento";

        $whereConditions = [];
        $params = [];

        // Filtros
        if (!empty($filtros['lote'])) {
            $whereConditions[] = "a.IdLote = :id_lote";
            $params[':id_lote'] = $filtros['lote'];
        }
        if (!empty($filtros['brinco'])) {
            $whereConditions[] = "a.NumBrinco LIKE :brinco";
            $params[':brinco'] = '%' . $filtros['brinco'] . '%';
        }
        if (!empty($filtros['tipo'])) {
            $whereConditions[] = "a.Tipo = :tipo";
            $params[':tipo'] = $filtros['tipo'];
        }
        if (!empty($filtros['lote_status'])) {
            $whereConditions[] = "l.Status = :lote_status";
            $params[':lote_status'] = $filtros['lote_status'];
        }

        if (count($whereConditions) > 0) {
            $sql .= " WHERE " . implode(' AND ', $whereConditions);
        }

        // agrupa pelo animal para que o GROUP_CONCAT funcione
        $sql .= " GROUP BY a.IdAnimal, a.IdLote, l.Nome, a.NumBrinco, a.Tipo, a.Status";
        $sql .= " ORDER BY a.IdLote, a.NumBrinco";

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute($params);

        $animais = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // formata o array pra view
        $animaisArray = [];
        foreach ($animais as $animal) {
            $medicamentos = [];
            if (!empty($animal['MedicamentosNomes'])) {
                $medicamentos = explode(', ', $animal['MedicamentosNomes']);
            }
            $animaisArray[] = [
                'IdAnimal' => $animal['IdAnimal'],
                'IdLote' => $animal['IdLote'],
                'LoteNome' => $animal['LoteNome'],
                'NumBrinco' => $animal['NumBrinco'],
                'Tipo' => $animal['Tipo'],
                'Status' => $animal['Status'],
                'medicamentos' => $medicamentos
            ];
        }
        return $animaisArray;
    }

    public function buscarAnimalPorId($id)
    {
        // 1. Busca os dados básicos do animal
        $sql = "SELECT IdAnimal, IdLote, NumBrinco, Tipo, idPeso, Status
                FROM animal 
                WHERE IdAnimal = :id";

        $stmt = $this->conexao->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        $animal = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($animal) {
            // 2. Busca os medicamentos e doses desse animal
            $sqlMed = "SELECT m.IdMedicamento, m.Nome, am.Dose 
                       FROM animal_medicamento am
                       JOIN medicamento m ON am.IdMedicamento = m.IdMedicamento
                       WHERE am.IdAnimal = :id";

            $stmtMed = $this->conexao->prepare($sqlMed);
            $stmtMed->bindValue(':id', $id);
            $stmtMed->execute();

            // Adiciona a lista de medicamentos ao array do animal
            $animal['medicamentos_detalhes'] = $stmtMed->fetchAll(PDO::FETCH_ASSOC);
        }

        return $animal;
    }

    public function atualizarAnimal()
    {
        $this->conexao->beginTransaction();

        try {
            $Animal = new animal($_POST);
            $Animal->setIdAnimal($_POST['IdAnimal']);

            // 1. Atualiza dados básicos
            $sql = "UPDATE animal SET IdLote = :IdLote, NumBrinco = :NumBrinco, Tipo = :Tipo, idPeso = :idPeso, Status = :Status
                    WHERE IdAnimal = :IdAnimal";

            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":IdLote", $Animal->getIdLote());
            $stmt->bindValue(":NumBrinco", $Animal->getNumBrinco());
            $stmt->bindValue(":Tipo", $Animal->getTipo());
            $stmt->bindValue(":Status", $Animal->getStatus());
            $stmt->bindValue(":idPeso", $Animal->getIdPeso());
            $stmt->bindValue(":IdAnimal", $Animal->getIdAnimal());
            $stmt->execute();

            // 2. Atualiza Medicamentos:
            // Estratégia: Remove todos os antigos e insere os que estão no formulário agora.

            // A. Remove antigos
            $delStmt = $this->conexao->prepare("DELETE FROM animal_medicamento WHERE IdAnimal = :IdAnimal");
            $delStmt->bindValue(":IdAnimal", $Animal->getIdAnimal());
            $delStmt->execute();

            // B. Insere novos (se houver)
            if (!empty($_POST['idMedicamentos'])) {
                $stmtMed = $this->conexao->prepare(
                    'INSERT INTO animal_medicamento (IdAnimal, IdMedicamento, Data, Dose) 
                     VALUES (:IdAnimal, :IdMedicamento, :Data, :Dose)'
                );

                // Mantemos a data original se possível, ou usamos a data de hoje para a edição?
                // Simplificação: Usando data atual da edição. 
                // (Para manter a data original, seria necessário um hidden field no form)
                $dataAtual = date('Y-m-d');
                $doses = $_POST['doses'] ?? [];

                foreach ($_POST['idMedicamentos'] as $index => $idMedicamento) {
                    if (!empty($idMedicamento)) {
                        $doseAplicada = $doses[$index] ?? '';

                        $stmtMed->bindValue(":IdAnimal", $Animal->getIdAnimal());
                        $stmtMed->bindValue(":IdMedicamento", $idMedicamento);
                        $stmtMed->bindValue(":Data", $dataAtual);
                        $stmtMed->bindValue(":Dose", $doseAplicada);
                        $stmtMed->execute();
                    }
                }
            }

            $this->conexao->commit();
            header("Location: ../View/listarAnimais.php");
            exit;
        } catch (Exception $e) {
            $this->conexao->rollBack();
            print_r($e->getMessage());
            exit;
        }
    }
}
