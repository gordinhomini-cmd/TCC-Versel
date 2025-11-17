<?php
include_once __DIR__ . '/../DAO/receitaDAO.php';
include_once __DIR__ . '/../DAO/gastoDAO.php';

$receitaDAO = new receitaDAO();
$gastoDAO = new gastoDAO();

$filtros = [];
if (!empty($_GET['data_inicio'])) $filtros['data_inicio'] = $_GET['data_inicio'];
if (!empty($_GET['data_fim'])) $filtros['data_fim'] = $_GET['data_fim'];

$receitas = $receitaDAO->listarTodasReceitas($filtros);
$gastos = $gastoDAO->listarTodosGastos($filtros);

// Calcular totais
$totalReceitas = array_sum(array_column($receitas, 'Valor'));
$totalGastos = array_sum(array_column($gastos, 'Valor'));
$lucro = $totalReceitas - $totalGastos;

// Combinar e ordenar por data (mais recentes primeiro)
$todosLancamentos = [];

foreach ($receitas as $receita) {
    $todosLancamentos[] = [
        'tipo' => 'Receita',
        'data' => $receita['Data'],
        'valor' => $receita['Valor'],
        'categoria' => $receita['TipoReceita'],
        'propriedade' => $receita['NomePropriedade'],
        'descricao' => $receita['Descricao'] ?? '-'
    ];
}

foreach ($gastos as $gasto) {
    $todosLancamentos[] = [
        'tipo' => 'Despesa',
        'data' => $gasto['Data'],
        'valor' => $gasto['Valor'],
        'categoria' => $gasto['TipoGasto'],
        'propriedade' => $gasto['NomePropriedade'],
        'descricao' => $gasto['Descricao'] ?? '-'
    ];
}

// Ordenar por data (mais recente primeiro)
usort($todosLancamentos, function ($a, $b) {
    return strtotime($b['data']) - strtotime($a['data']);
});

// Limitar aos últimos 20 registros
$todosLancamentos = array_slice($todosLancamentos, 0, 20);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumo Financeiro</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <div class="containerInicial">
        <h2 class="titulo">Resumo Financeiro</h2>

        <form method="GET" class="form-filtro">
            <div class="filtro-item">
                <label>De:</label>
                <input type="date" name="data_inicio" value="<?= $_GET['data_inicio'] ?? '' ?>">
            </div>
            <div class="filtro-item">
                <label>Até:</label>
                <input type="date" name="data_fim" value="<?= $_GET['data_fim'] ?? '' ?>">
            </div>
            <div class="filtro-botoes">
                <button type="submit" class="btn-filtro">Filtrar</button>
                <a href="resumoFinanceiro.php" class="btn-limpar">Limpar</a>
            </div>
        </form>

        <div class="cards-resumo">
            <div class="card-resumo receitas">
                <h3>Total de Receitas</h3>
                <p class="valor">R$ <?= number_format($totalReceitas, 2, ',', '.') ?></p>
            </div>

            <div class="card-resumo despesas">
                <h3>Total de Despesas</h3>
                <p class="valor">R$ <?= number_format($totalGastos, 2, ',', '.') ?></p>
            </div>

            <div class="card-resumo <?= $lucro >= 0 ? 'lucro' : 'prejuizo' ?>">
                <h3><?= $lucro >= 0 ? 'Lucro' : 'Prejuízo' ?></h3>
                <p class="valor">R$ <?= number_format(abs($lucro), 2, ',', '.') ?></p>
            </div>
        </div>

        <!-- Tabela de últimos lançamentos -->
        <div class="tabela-lancamentos">
            <h3>Últimos Lançamentos Financeiros</h3>

            <?php if (count($todosLancamentos) > 0): ?>
                <table class="styled-table">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Tipo</th>
                            <th>Categoria</th>
                            <th>Propriedade</th>
                            <th>Valor</th>
                            <th>Descrição</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($todosLancamentos as $lancamento): ?>
                            <tr class="<?= $lancamento['tipo'] == 'Receita' ? 'linha-receita' : 'linha-despesa' ?>">
                                <td><?= date('d/m/Y', strtotime($lancamento['data'])) ?></td>
                                <td>
                                    <span class="badge <?= $lancamento['tipo'] == 'Receita' ? 'badge-receita' : 'badge-despesa' ?>">
                                        <?= $lancamento['tipo'] ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($lancamento['categoria']) ?></td>
                                <td><?= htmlspecialchars($lancamento['propriedade']) ?></td>
                                <td class="valor-<?= strtolower($lancamento['tipo']) ?>">
                                    R$ <?= number_format($lancamento['valor'], 2, ',', '.') ?>
                                </td>
                                <td><?= htmlspecialchars($lancamento['descricao']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Nenhum lançamento encontrado no período selecionado.</p>
            <?php endif; ?>
        </div>

        <div class="acoes-rapidas">
            <a href="cadastroReceita.php" class="btn">Nova Receita</a>
            <a href="cadastroGasto.php" class="btn">Nova Despesa</a>
            <a href="listarReceitas.php" class="btn">Ver Receitas</a>
            <a href="listarGastos.php" class="btn">Ver Despesas</a>
            <a href="graficoFinanceiro.php" class="btn">Ver Gráfico</a>
            <a href="inicial.php" class="btn btn-voltar">← Voltar ao Menu</a>
        </div>
    </div>

</body>

</html>