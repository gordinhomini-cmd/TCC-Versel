<?php
include_once __DIR__ . '/../dao/medicamentoDAO.php';

/*
// Descomente esta seção se precisar de login obrigatório
session_start();
if (!isset($_SESSION['IdUsuario'])) {
    header("Location: index.php");
    exit();
}
*/

// 2. Busca os dados
if (!isset($_GET['id'])) {
    header("Location: listarMedicamento.php");
    exit;
}

$dao = new medicamentoDAO();
$medicamento = $dao->buscarMedicamentoPorId($_GET['id']);

if (!$medicamento) {
    header("Location: listarMedicamento.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Medicamento</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <main class="main-content">
        <div class="login-box" style="width:400px;">
            <h2>Editar Medicamento</h2>

            <form method="post" action="../Controller/MedicamentoController.php">
                
                <input type="hidden" name="IdMedicamento" value="<?= htmlspecialchars($medicamento['IdMedicamento']) ?>">

                <div class="input-group">
                    <label for="Nome">Nome do Medicamento <span style="color:red;">*</span></label>
                    <input type="text" id="Nome" name="Nome" required value="<?= htmlspecialchars($medicamento['Nome']) ?>">
                </div>

                <div class="input-group">
                    <label for="Tipo">Tipo <span style="color:red;">*</span></label>
                    <select id="Tipo" name="Tipo" required>
                        <option value="Antibiótico" <?= ($medicamento['Tipo'] == 'Antibiótico') ? 'selected' : '' ?>>Antibiótico</option>
                        <option value="Anti-inflamatório" <?= ($medicamento['Tipo'] == 'Anti-inflamatório') ? 'selected' : '' ?>>Anti-inflamatório</option>
                        <option value="Antiparasitário" <?= ($medicamento['Tipo'] == 'Antiparasitário') ? 'selected' : '' ?>>Antiparasitário (Vermífugo)</option>
                        <option value="Suplemento" <?= ($medicamento['Tipo'] == 'Suplemento') ? 'selected' : '' ?>>Suplemento / Vitamina</option>
                        <option value="Vacina" <?= ($medicamento['Tipo'] == 'Vacina') ? 'selected' : '' ?>>Vacina</option>
                    </select>
                </div>
                
                <hr class="form-separator">
                <label class="form-section-title">Dosagem Padrão</label>

                <div class="input-group">
                    <label for="DosePadrao">Dose <span style="color:red;">*</span></label>
                    <input type="number" step="0.01" id="DosePadrao" name="DosePadrao" required 
                           value="<?= htmlspecialchars($medicamento['DosePadrao']) ?>">
                </div>
                
                <div class="input-group">
                    <label for="Unidade">Unidade <span style="color:red;">*</span></label>
                    <select id="Unidade" name="Unidade" required>
                        <option value="ml" <?= ($medicamento['Unidade'] == 'ml') ? 'selected' : '' ?>>ml (mililitro)</option>
                        <option value="mg" <?= ($medicamento['Unidade'] == 'mg') ? 'selected' : '' ?>>mg (miligrama)</option>
                        <option value="comp" <?= ($medicamento['Unidade'] == 'comp') ? 'selected' : '' ?>>comp (comprimido)</option>
                    </select>
                </div>

                <div class="input-group">
                    <label for="ReferenciaPeso">Para cada (kg)</label>
                    <input type="number" step="0.01" id="ReferenciaPeso" name="ReferenciaPeso" 
                           value="<?= htmlspecialchars($medicamento['ReferenciaPeso']) ?>">
                </div>

                <button type="submit" class="btn-cadastro-lote">Salvar Alterações</button>
            </form>
        </div>
    </main>
</body>

</html>v