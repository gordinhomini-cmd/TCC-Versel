<?php
include_once __DIR__ . '/../DAO/gastoDAO.php';

$dao = new gastoDAO();

// Filtros
$filtros = [];
if (!empty($_GET['tipo'])) $filtros['tipo'] = $_GET['tipo'];
if (!empty($_GET['data_inicio'])) $filtros['data_inicio'] = $_GET['data_inicio'];
if (!empty($_GET['data_fim'])) $filtros['data_fim'] = $_GET['data_fim'];

$gastos = $dao->listarTodosGastos($filtros);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Despesas</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <div class="containerInicial">
        <h2>Lista de Despesas</h2>

        <!-- Filtros -->
        <div class="filtros" style="margin-bottom: 20px; padding: 15px; background: #f5f5f5; border-radius: 8px;">
            <form method="GET" style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">
                <div>
                    <label for="tipo">Tipo:</label>
                    <select name="tipo" id="tipo">
                        <option value="">Todos</option>
                        <option value="Ração" <?= ($_GET['tipo'] ?? '') == 'Ração' ? 'selected' : '' ?>>Ração</option>
                        <option value="Medicamentos" <?= ($_GET['tipo'] ?? '') == 'Medicamentos' ? 'selected' : '' ?>>Medicamentos</option>
                        <option value="Veterinário" <?= ($_GET['tipo'] ?? '') == 'Veterinário' ? 'selected' : '' ?>>Veterinário</option>
                        <option value="Combustível" <?= ($_GET['tipo'] ?? '') == 'Combustível' ? 'selected' : '' ?>>Combustível</option>
                        <option value="Manutenção" <?= ($_GET['tipo'] ?? '') == 'Manutenção' ? 'selected' : '' ?>>Manutenção</option>
                        <option value="Funcionários" <?= ($_GET['tipo'] ?? '') == 'Funcionários' ? 'selected' : '' ?>>Funcionários</option>
                        <option value="Outros" <?= ($_GET['tipo'] ?? '') == 'Outros' ? 'selected' : '' ?>>Outros</option>
                    </select>
                </div>
                <div>
                    <label for="data_inicio">Data Início:</label>
                    <input type="date" name="data_inicio" id="data_inicio" value="<?= $_GET['data_inicio'] ?? '' ?>">
                </div>
                <div>
                    <label for="data_fim">Data Fim:</label>
                    <input type="date" name="data_fim" id="data_fim" value="<?= $_GET['data_fim'] ?? '' ?>">
                </div>
                <button type="submit" class="btn" style="height: 35px;">Filtrar</button>
                <a href="listarGastos.php" class="btn" style="height: 35px; text-decoration: none; display: flex; align-items: center;">Limpar</a>
            </form>
        </div>

        <?php if (count($gastos) > 0): ?>
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>Propriedade</th>
                        <th>Tipo</th>
                        <th>Valor</th>
                        <th>Data</th>
                        <th>Descrição</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $totalGastos = 0;
                    foreach ($gastos as $gasto): 
                        $totalGastos += $gasto['Valor'];
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($gasto['NomePropriedade']) ?></td>
                            <td><?= htmlspecialchars($gasto['TipoGasto']) ?></td>
                            <td>R$ <?= number_format($gasto['Valor'], 2, ',', '.') ?></td>
                            <td><?= date('d/m/Y', strtotime($gasto['Data'])) ?></td>
                            <td><?= htmlspecialchars($gasto['Descricao'] ?? '-') ?></td>
                            <td>
                                <a href="editarGasto.php?id=<?= $gasto['IdGasto'] ?>" class="textodabox">Editar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background-color: #ffe8e8; font-weight: bold;">
                        <td colspan="2">TOTAL</td>
                        <td>R$ <?= number_format($totalGastos, 2, ',', '.') ?></td>
                        <td colspan="3"></td>
                    </tr>
                </tfoot>
            </table>
        <?php else: ?>
            <p>Nenhuma despesa encontrada.</p>
        <?php endif; ?>

        <div style="margin-top: 20px;">
            <a href="cadastroGasto.php" class="btn">Nova Despesa</a>
        </div>
    </div>

    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>

</html>
