<?php
include_once __DIR__ . '/../DAO/gastoDAO.php';

if (!isset($_GET['id'])) {
    header("Location: listarGastos.php");
    exit;
}

$dao = new gastoDAO();
$gasto = $dao->buscarGastoPorId($_GET['id']);

if (!$gasto) {
    header("Location: listarGastos.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Despesa</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <main class="main-content">
        <div class="login-box" style="width:500px;">
            <h2>Editar Despesa</h2>

            <form method="post" action="../Controller/GastoController.php">
                
                <input type="hidden" name="IdGasto" value="<?= htmlspecialchars($gasto['IdGasto']) ?>">

                <div class="input-group">
                    <label for="IdPropriedade">ID da Propriedade <span style="color:red;">*</span></label>
                    <input type="number" id="IdPropriedade" name="IdPropriedade" required min="1" value="<?= htmlspecialchars($gasto['IdPropriedade']) ?>">
                </div>

                <div class="input-group">
                    <label for="TipoGasto">Tipo de Despesa <span style="color:red;">*</span></label>
                    <select id="TipoGasto" name="TipoGasto" required>
                        <option value="">Selecione o tipo</option>
                        <option value="Ração" <?= ($gasto['TipoGasto'] == 'Ração') ? 'selected' : '' ?>>Ração</option>
                        <option value="Medicamentos" <?= ($gasto['TipoGasto'] == 'Medicamentos') ? 'selected' : '' ?>>Medicamentos</option>
                        <option value="Veterinário" <?= ($gasto['TipoGasto'] == 'Veterinário') ? 'selected' : '' ?>>Veterinário</option>
                        <option value="Combustível" <?= ($gasto['TipoGasto'] == 'Combustível') ? 'selected' : '' ?>>Combustível</option>
                        <option value="Manutenção" <?= ($gasto['TipoGasto'] == 'Manutenção') ? 'selected' : '' ?>>Manutenção</option>
                        <option value="Funcionários" <?= ($gasto['TipoGasto'] == 'Funcionários') ? 'selected' : '' ?>>Funcionários</option>
                        <option value="Energia Elétrica" <?= ($gasto['TipoGasto'] == 'Energia Elétrica') ? 'selected' : '' ?>>Energia Elétrica</option>
                        <option value="Água" <?= ($gasto['TipoGasto'] == 'Água') ? 'selected' : '' ?>>Água</option>
                        <option value="Impostos" <?= ($gasto['TipoGasto'] == 'Impostos') ? 'selected' : '' ?>>Impostos</option>
                        <option value="Outros" <?= ($gasto['TipoGasto'] == 'Outros') ? 'selected' : '' ?>>Outros</option>
                    </select>
                </div>

                <div class="input-group">
                    <label for="Valor">Valor (R$) <span style="color:red;">*</span></label>
                    <input type="number" id="Valor" name="Valor" step="0.01" min="0" required value="<?= htmlspecialchars($gasto['Valor']) ?>">
                </div>

                <div class="input-group">
                    <label for="Data">Data <span style="color:red;">*</span></label>
                    <input type="date" id="Data" name="Data" required value="<?= htmlspecialchars($gasto['Data']) ?>">
                </div>

                <div class="input-group">
                    <label for="Descricao">Descrição</label>
                    <textarea id="Descricao" name="Descricao" rows="3" placeholder="Detalhes sobre a despesa (opcional)"><?= htmlspecialchars($gasto['Descricao'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn">Salvar Alterações</button>
            </form>

            <div style="margin-top: 15px;">
                <a href="listarGastos.php" class="btn" style="background-color: #6c757d;">Voltar</a>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>

</html>