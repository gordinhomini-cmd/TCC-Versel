<?php
include_once __DIR__ . '/../DAO/receitaDAO.php';
include_once __DIR__ . '/../DAO/gastoDAO.php';

$receitaDAO = new receitaDAO();
$gastoDAO = new gastoDAO();

$periodoGrafico = $_GET['periodo'] ?? '6';
$mesesGrafico = (int)$periodoGrafico;

$filtros = [];
if (!empty($_GET['data_inicio'])) $filtros['data_inicio'] = $_GET['data_inicio'];
if (!empty($_GET['data_fim'])) $filtros['data_fim'] = $_GET['data_fim'];

$receitas = $receitaDAO->listarTodasReceitas($filtros);
$gastos = $gastoDAO->listarTodosGastos($filtros);

// Preparar dados para o gráfico
$dadosGrafico = [];
for ($i = $mesesGrafico - 1; $i >= 0; $i--) {
    $mes = date('Y-m', strtotime("-$i months"));
    $mesNome = date('M/Y', strtotime("-$i months"));

    $receitasMes = array_filter($receitas, function ($r) use ($mes) {
        return strpos($r['Data'], $mes) === 0;
    });

    $gastosMes = array_filter($gastos, function ($g) use ($mes) {
        return strpos($g['Data'], $mes) === 0;
    });

    $dadosGrafico[] = [
        'mes' => $mesNome,
        'receitas' => array_sum(array_column($receitasMes, 'Valor')),
        'gastos' => array_sum(array_column($gastosMes, 'Valor'))
    ];
}

$titulosGrafico = [
    '3' => 'Últimos 3 Meses',
    '6' => 'Últimos 6 Meses',
    '12' => 'Último Ano',
    '24' => 'Últimos 2 Anos'
];
$tituloGrafico = $titulosGrafico[$periodoGrafico] ?? 'Últimos 6 Meses';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desempenho Financeiro</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <div class="containerInicial">
        <h2 class="titulo">Desempenho Financeiro</h2>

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
                <a href="graficoFinanceiro.php" class="btn-limpar">Limpar</a>
            </div>
        </form>

        <div class="periodo-botoes">
            <a href="?periodo=3<?= !empty($_GET['data_inicio']) ? '&data_inicio=' . $_GET['data_inicio'] : '' ?><?= !empty($_GET['data_fim']) ? '&data_fim=' . $_GET['data_fim'] : '' ?>"
                class="btn-periodo <?= $periodoGrafico == '3' ? 'ativo' : '' ?>">3 Meses</a>
            <a href="?periodo=6<?= !empty($_GET['data_inicio']) ? '&data_inicio=' . $_GET['data_inicio'] : '' ?><?= !empty($_GET['data_fim']) ? '&data_fim=' . $_GET['data_fim'] : '' ?>"
                class="btn-periodo <?= $periodoGrafico == '6' ? 'ativo' : '' ?>">6 Meses</a>
            <a href="?periodo=12<?= !empty($_GET['data_inicio']) ? '&data_inicio=' . $_GET['data_inicio'] : '' ?><?= !empty($_GET['data_fim']) ? '&data_fim=' . $_GET['data_fim'] : '' ?>"
                class="btn-periodo <?= $periodoGrafico == '12' ? 'ativo' : '' ?>">1 Ano</a>
            <a href="?periodo=24<?= !empty($_GET['data_inicio']) ? '&data_inicio=' . $_GET['data_inicio'] : '' ?><?= !empty($_GET['data_fim']) ? '&data_fim=' . $_GET['data_fim'] : '' ?>"
                class="btn-periodo <?= $periodoGrafico == '24' ? 'ativo' : '' ?>">2 Anos</a>
        </div>

        <div class="grafico-container">
            <h3>Evolução Financeira (<?= $tituloGrafico ?>)</h3>
            <canvas id="graficoFinanceiro"></canvas>
        </div>

        <div class="acoes-rapidas">
            <a href="cadastroReceita.php" class="btn">Nova Receita</a>
            <a href="cadastroGasto.php" class="btn">Nova Despesa</a>
            <a href="listarReceitas.php" class="btn">Ver Receitas</a>
            <a href="listarGastos.php" class="btn">Ver Despesas</a>
            <a href="inicial.php" class="btn btn-voltar">← Voltar ao Menu</a>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('graficoFinanceiro').getContext('2d');
        const dadosGrafico = <?= json_encode($dadosGrafico) ?>;

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: dadosGrafico.map(d => d.mes),
                datasets: [{
                    label: 'Receitas',
                    data: dadosGrafico.map(d => d.receitas),
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4
                }, {
                    label: 'Despesas',
                    data: dadosGrafico.map(d => d.gastos),
                    borderColor: '#dc3545',
                    backgroundColor: 'rgba(220, 53, 69, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'R$ ' + value.toLocaleString('pt-BR');
                            }
                        }
                    }
                }
            }
        });
    </script>

</body>

</html>