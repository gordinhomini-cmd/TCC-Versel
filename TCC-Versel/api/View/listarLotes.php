<?php
include_once __DIR__ . '/../dao/loteDAO.php';

/*
// Descomente esta seção se precisar de login obrigatório
session_start();
if (!isset($_SESSION['IdUsuario'])) {
    header("Location: index.php");
    exit();
}
*/

// 1. LÊ OS FILTROS DA URL (GET)
$filtros = [];
if (!empty($_GET['filtro_nome'])) {
    $filtros['nome'] = $_GET['filtro_nome'];
}
if (!empty($_GET['filtro_status'])) {
    $filtros['status'] = $_GET['filtro_status'];
}
if (!empty($_GET['filtro_data_inicio'])) {
    $filtros['data_inicio'] = $_GET['filtro_data_inicio'];
}
if (!empty($_GET['filtro_data_fim'])) {
    $filtros['data_fim'] = $_GET['filtro_data_fim'];
}

$loteDAO = new loteDAO();
// 2. PASSA OS FILTROS PARA O DAO
$lotes = $loteDAO->listarTodosLotes($filtros);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Lotes Cadastrados</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <main>
        <div class="containerInicial">
            <h2 class="titulo">Lotes Cadastrados</h2>
            <p class="titulo">Abaixo estão todos os lotes registrados na propriedade.</p>
            <br>

            <form action="listarLotes.php" method="GET" class="form-filtro">
                <div class="filtro-item">
                    <label for="filtro_nome">Nome do Lote</label>
                    <input type="text" id="filtro_nome" name="filtro_nome"
                        value="<?= htmlspecialchars($_GET['filtro_nome'] ?? '') ?>">
                </div>

                <div class="filtro-item">
                    <label for="filtro_status">Status</label>
                    <select id="filtro_status" name="filtro_status">
                        <option value="">Todos</option>
                        <option value="Ativo" <?= ($_GET['filtro_status'] ?? '') == 'Ativo' ? 'selected' : ''; ?>>Ativo</option>
                        <!--<option value="Inativo" <?= ($_GET['filtro_status'] ?? '') == 'Inativo' ? 'selected' : ''; ?>>Inativo</option>-->
                        <option value="Vendido" <?= ($_GET['filtro_status'] ?? '') == 'Vendido' ? 'selected' : ''; ?>>Vendido</option>
                    </select>
                </div>

                <div class="filtro-item">
                    <label for="filtro_data_inicio">Data Início</label>
                    <input type="date" id="filtro_data_inicio" name="filtro_data_inicio"
                        value="<?= htmlspecialchars($_GET['filtro_data_inicio'] ?? '') ?>">
                </div>

                <div class="filtro-item">
                    <label for="filtro_data_fim">Data Fim</label>
                    <input type="date" id="filtro_data_fim" name="filtro_data_fim"
                        value="<?= htmlspecialchars($_GET['filtro_data_fim'] ?? '') ?>">
                </div>

                <div class="filtro-botoes">
                    <button type="submit" class="btn-filtro">Filtrar</button>
                    <a href="listarLotes.php" class="btn-limpar">Limpar</a>
                </div>
            </form>
            <br>
            <?php if (count($lotes) > 0): ?>
                <table class="styled-table">
                    <thead>
                        <tr>
                            <th class="textodaboxtitle">Nome da Propriedade</th>
                            <th class="textodaboxtitle">Nome do Lote</th>
                            <th class="textodaboxtitle">Número de Animais Ativos</th>
                            <th class="textodaboxtitle">Número Total de Animais</th>
                            <th class="textodaboxtitle">Status</th>
                            <th class="textodaboxtitle">Data de Cadastro</th>
                            <th class="textodaboxtitle">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lotes as $lote): ?>
                            <tr>
                                <td class="textodabox"><?= ($lote['NomeFazenda']) ?></td>
                                <td class="textodabox"><?= ($lote['NomeLote']) ?></td>
                                <td class="textodabox"><?= htmlspecialchars($lote['QuantidadeAnimais']) ?></td>
                                <td class="textodabox"><?= htmlspecialchars($lote['TotalAnimaisHistorico']) ?></td>
                                <td class="textodabox"><?= ($lote['Status']) ?></td>
                                <td class="textodabox"><?= date('d/m/Y', strtotime($lote['DataCadastro'])) ?></td>
                                <td>
                                    <a href="formEditarLote.php?id=<?= $lote['IdLote'] ?>" class="textodabox">Editar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Nenhum lote encontrado com os filtros aplicados.</p>
            <?php endif; ?>

            <br>
            <div class="links">
                <a href="inicial.php">Voltar para o início</a>
            </div>
        </div>
    </main>

    <?php // include __DIR__ . '/includes/footer.php'; 
    ?>
</body>

</html>