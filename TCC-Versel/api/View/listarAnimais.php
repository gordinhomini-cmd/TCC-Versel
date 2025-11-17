<?php
include_once __DIR__ . '/../dao/animalDAO.php';
include_once __DIR__ . '/../dao/loteDAO.php';

/*
Descomentar esta seção para de login obrigatório
session_start();
if (!isset($_SESSION['IdUsuario'])) {
    header("Location: index.php");
    exit();
}
*/
$filtros = [];
if (!empty($_GET['filtro_lote'])) {
    $filtros['lote'] = $_GET['filtro_lote'];
}
if (!empty($_GET['filtro_brinco'])) {
    $filtros['brinco'] = $_GET['filtro_brinco'];
}
if (!empty($_GET['filtro_tipo'])) {
    $filtros['tipo'] = $_GET['filtro_tipo'];
}
if (!empty($_GET['filtro_lote_status'])) {
    $filtros['lote_status'] = $_GET['filtro_lote_status'];
}

$animalDAO = new animalDAO();
// 2. PASSA OS FILTROS PARA O DAO
$animais = $animalDAO->listarTodosAnimais($filtros);

// Busca a lista de lotes para o <select>
$loteDAO = new loteDAO();
$listaDeLotes = $loteDAO->listarNomesLotes();

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Animais Cadastrados</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/header.css">
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <main>
        <div class="containerInicial">
            <h2>Animais Cadastrados</h2>
            <p>Abaixo estão listados todos os animais registrados.</p>
            <br>

            <form action="listarAnimais.php" method="GET" class="form-filtro">

                <div class="filtro-item">
                    <label for="filtro_lote">Lote</label>
                    <select id="filtro_lote" name="filtro_lote">
                        <option value="">Todos os Lotes</option>
                        <?php foreach ($listaDeLotes as $lote): ?>
                            <option value="<?= htmlspecialchars($lote['IdLote']) ?>"
                                <?= ($_GET['filtro_lote'] ?? '') == $lote['IdLote'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($lote['Nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filtro-item">
                    <label for="filtro_lote_status">Status do Lote</label>
                    <select id="filtro_lote_status" name="filtro_lote_status">
                        <option value="" <?= ($_GET['filtro_lote_status'] ?? '') == '' ? 'selected' : ''; ?>>Todos (Ativos e Vendidos)</option>
                        <option value="Ativo" <?= ($_GET['filtro_lote_status'] ?? '') == 'Ativo' ? 'selected' : ''; ?>>Somente Ativos</option>
                        <option value="Vendido" <?= ($_GET['filtro_lote_status'] ?? '') == 'Vendido' ? 'selected' : ''; ?>>Somente Vendidos</option>
                    </select>
                </div>

                <div class="filtro-item">
                    <label for="filtro_brinco">Nº do Brinco</label>
                    <input type="text" id="filtro_brinco" name="filtro_brinco"
                        value="<?= htmlspecialchars($_GET['filtro_brinco'] ?? '') ?>">
                </div>

                <div class="filtro-item">
                    <label for="filtro_tipo">Tipo de Animal</label>
                    <select id="filtro_tipo" name="filtro_tipo">
                        <option value="">Todos os Tipos</option>
                        <option value="Matriz" <?= ($_GET['filtro_tipo'] ?? '') == 'Matriz' ? 'selected' : ''; ?>>Matriz</option>
                        <option value="Bezerro" <?= ($_GET['filtro_tipo'] ?? '') == 'Bezerro' ? 'selected' : ''; ?>>Bezerro</option>
                        <option value="Novilho(a)" <?= ($_GET['filtro_tipo'] ?? '') == 'Novilho(a)' ? 'selected' : ''; ?>>Novilho(a)</option>
                        <option value="Boi" <?= ($_GET['filtro_tipo'] ?? '') == 'Boi' ? 'selected' : ''; ?>>Boi</option>
                        <option value="Touro" <?= ($_GET['filtro_tipo'] ?? '') == 'Touro' ? 'selected' : ''; ?>>Touro</option>
                    </select>
                </div>

                <div class="filtro-botoes">
                    <button type="submit" class="btn-filtro">Filtrar</button>
                    <a href="listarAnimais.php" class="btn-limpar">Limpar</a>
                </div>
            </form>
            <br>

            <?php if (count($animais) > 0): ?>
                <table class="styled-table">
                    <thead>
                        <tr>
                            <th>Nome do Lote</th>
                            <th>Brinco</th>
                            <th>Tipo</th>
                            <th>Medicamentos</th>
                            <th>Situação</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($animais as $animal): ?>
                            <tr>
                                <td><?= htmlspecialchars($animal['LoteNome']) ?></td>
                                <td><?= htmlspecialchars($animal['NumBrinco']) ?></td>
                                <td><?= htmlspecialchars($animal['Tipo']) ?></td>
                                <td>
                                    <ul>
                                        <?php foreach ($animal['medicamentos'] as $medicamentoNome): ?>
                                            <li><?= ($medicamentoNome) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </td>
                                <td><?= ($animal['Status']) ?></td>
                                <td>
                                    <a href="formEditarAnimal.php?id=<?= $animal['IdAnimal'] ?>" class="textodabox">Editar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Nenhum animal encontrado com os filtros aplicados.</p>
            <?php endif; ?>

            <br>
            <div class="links">
                <a href="inicial.php">Voltar para o início</a>
            </div>
        </div>
    </main>

    <?php //include __DIR__ . '/includes/footer.php'; 
    ?>
</body>

</html>