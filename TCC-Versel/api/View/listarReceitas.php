<?php
include_once __DIR__ . '/../DAO/receitaDAO.php';

$dao = new receitaDAO();

// Filtros
$filtros = [];
if (!empty($_GET['tipo'])) $filtros['tipo'] = $_GET['tipo'];
if (!empty($_GET['data_inicio'])) $filtros['data_inicio'] = $_GET['data_inicio'];
if (!empty($_GET['data_fim'])) $filtros['data_fim'] = $_GET['data_fim'];

$receitas = $dao->listarTodasReceitas($filtros);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Receitas</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <div class="containerInicial">
        <h2>Lista de Receitas</h2>

        <!-- Filtros -->
        <div class="filtros" style="margin-bottom: 20px; padding: 15px; background: #f5f5f5; border-radius: 8px;">
            <form method="GET" style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">
                <div>
                    <label for="tipo">Tipo:</label>
                    <select name="tipo" id="tipo">
                        <option value="">Todos</option>
                        <option value="Venda de Gado" <?= ($_GET['tipo'] ?? '') == 'Venda de Gado' ? 'selected' : '' ?>>Venda de Gado</option>
                        <option value="Venda de Leite" <?= ($_GET['tipo'] ?? '') == 'Venda de Leite' ? 'selected' : '' ?>>Venda de Leite</option>
                        <option value="Venda de Queijo" <?= ($_GET['tipo'] ?? '') == 'Venda de Queijo' ? 'selected' : '' ?>>Venda de Queijo</option>
                        <option value="Aluguel de Pasto" <?= ($_GET['tipo'] ?? '') == 'Aluguel de Pasto' ? 'selected' : '' ?>>Aluguel de Pasto</option>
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
                <a href="listarReceitas.php" class="btn" style="height: 35px; text-decoration: none; display: flex; align-items: center;">Limpar</a>
            </form>
        </div>

        <?php if (count($receitas) > 0): ?>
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
                    $totalReceitas = 0;
                    foreach ($receitas as $receita): 
                        $totalReceitas += $receita['Valor'];
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($receita['NomePropriedade']) ?></td>
                            <td><?= htmlspecialchars($receita['TipoReceita']) ?></td>
                            <td>R$ <?= number_format($receita['Valor'], 2, ',', '.') ?></td>
                            <td><?= date('d/m/Y', strtotime($receita['Data'])) ?></td>
                            <td><?= htmlspecialchars($receita['Descricao'] ?? '-') ?></td>
                            <td>
                                <a href="editarReceita.php?id=<?= $receita['IdReceita'] ?>" class="textodabox">Editar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background-color: #e8f5e8; font-weight: bold;">
                        <td colspan="2">TOTAL</td>
                        <td>R$ <?= number_format($totalReceitas, 2, ',', '.') ?></td>
                        <td colspan="3"></td>
                    </tr>
                </tfoot>
            </table>
        <?php else: ?>
            <p>Nenhuma receita encontrada.</p>
        <?php endif; ?>

        <div style="margin-top: 20px;">
            <a href="cadastroReceita.php" class="btn">Nova Receita</a>
        </div>
    </div>

    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>

</html>
