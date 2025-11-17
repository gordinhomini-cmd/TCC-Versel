<?php
include_once __DIR__ . '/../dao/animalDAO.php';
include_once __DIR__ . '/../dao/loteDAO.php';
include_once __DIR__ . '/../dao/medicamentoDAO.php';

/*
// Descomente esta seção se precisar de login obrigatório
session_start();
if (!isset($_SESSION['IdUsuario'])) {
    header("Location: index.php");
    exit();
}
*/

if (!isset($_GET['id'])) {
    header("Location: editarAnimal.php");
    exit;
}

$animalDAO = new animalDAO();
$animal = $animalDAO->buscarAnimalPorId($_GET['id']);

if (!$animal) {
    header("Location: editarAnimal.php");
    exit;
}

$loteDAO = new loteDAO();
$listaDeLotes = $loteDAO->listarNomesLotesAtivos();

$medicamentoDAO = new medicamentoDAO();
$listaDeMedicamentos = $medicamentoDAO->listarNomesMedicamentos();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Animal</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <main class="main-content">
        <div class="login-box" style="width:500px;">
            <h2>Editando Animal: <?= htmlspecialchars($animal['NumBrinco']) ?></h2>

            <form method="post" action="../Controller/AnimalController.php">

                <input type="hidden" name="IdAnimal" value="<?= htmlspecialchars($animal['IdAnimal']) ?>">

                <div class="input-group">
                    <label for="IdLote">Lote <span style="color:red;">*</span></label>
                    <select id="IdLote" name="IdLote" required>
                        <?php foreach ($listaDeLotes as $lote): ?>
                            <option value="<?= htmlspecialchars($lote['IdLote']) ?>"
                                <?= ($animal['IdLote'] == $lote['IdLote']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($lote['Nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="input-group">
                    <label for="NumBrinco">Número do Brinco <span style="color:red;">*</span></label>
                    <input type="text" id="NumBrinco" name="NumBrinco" required value="<?= htmlspecialchars($animal['NumBrinco']) ?>">
                </div>

                <div class="input-group">
                    <label for="Tipo">Tipo <span style="color:red;">*</span></label>
                    <select id="Tipo" name="Tipo" required>
                        <option value="Matriz" <?= ($animal['Tipo'] == 'Matriz') ? 'selected' : '' ?>>Matriz</option>
                        <option value="Bezerro" <?= ($animal['Tipo'] == 'Bezerro') ? 'selected' : '' ?>>Bezerro</option>
                        <option value="Novilho(a)" <?= ($animal['Tipo'] == 'Novilho(a)') ? 'selected' : '' ?>>Novilho(a)</option>
                        <option value="Boi" <?= ($animal['Tipo'] == 'Boi') ? 'selected' : '' ?>>Boi</option>
                        <option value="Touro" <?= ($animal['Tipo'] == 'Touro') ? 'selected' : '' ?>>Touro</option>
                    </select>
                </div>

                <div class="input-group">
                    <label for="Status">Status <span style="color:red;">*</span></label>
                    <select id="Status" name="Status" required>
                        <option value="Ativo" <?= ($animal['Status'] == 'Ativo') ? 'selected' : '' ?>>Ativo</option>
                        <option value="Vendido" <?= ($animal['Status'] == 'Vendido') ? 'selected' : '' ?>>Vendido</option>
                        <option value="Morto(a)" <?= ($animal['Status'] == 'Morto(a)') ? 'selected' : '' ?>>Morto(a)</option>

                    </select>
                </div>

                <!-- <div class="input-group">
                    <label for="idPeso">ID do Peso (opcional)</label>
                    <input type="number" id="idPeso" name="idPeso" value="<?= htmlspecialchars($animal['idPeso']) ?>">
                </div>
                    -->
                <hr class="form-separator">

                <label class="lista-medicamentos-label">Medicamentos Aplicados</label>

                <div id="listaMedicamentos">

                    <?php
                    // faz uma linha para cada medicamento aplicado
                    if (!empty($animal['medicamentos_detalhes'])):
                        foreach ($animal['medicamentos_detalhes'] as $medExistente):
                    ?>
                            <div class="medicamento-row">
                                <div class="medicamento-col-nome">
                                    <select name="idMedicamentos[]" class="select-med">
                                        <option value="">Selecione...</option>
                                        <?php foreach ($listaDeMedicamentos as $med): ?>
                                            <option value="<?= htmlspecialchars($med['IdMedicamento']) ?>"
                                                <?= ($medExistente['IdMedicamento'] == $med['IdMedicamento']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($med['Nome']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="medicamento-col-dose">
                                    <input type="text" name="doses[]" placeholder="Dose" class="input-dose"
                                        value="<?= htmlspecialchars($medExistente['Dose']) ?>">
                                </div>
                                <button type="button" class="btn-remove-med" onclick="removerLinha(this)">X</button>
                            </div>
                        <?php
                        endforeach;
                    else:
                        // cria uma lonha vazia se não houver medicamentos
                        ?>
                        <div class="medicamento-row">
                            <div class="medicamento-col-nome">
                                <select name="idMedicamentos[]" class="select-med">
                                    <option value="">Selecione o Medicamento</option>
                                    <?php foreach ($listaDeMedicamentos as $med): ?>
                                        <option value="<?= htmlspecialchars($med['IdMedicamento']) ?>">
                                            <?= htmlspecialchars($med['Nome']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="medicamento-col-dose">
                                <input type="text" name="doses[]" placeholder="Dose" class="input-dose">
                            </div>
                            <button type="button" class="btn-remove-med" onclick="removerLinha(this)">X</button>
                        </div>
                    <?php endif; ?>

                </div>

                <button type="button" onclick="adicionarMedicamento()" class="btn-add-med">
                    + Adicionar Outro Medicamento
                </button>

                <button type="submit" class="btn-cadastro-animal">Salvar Alterações</button>

            </form>
        </div>
    </main>

    <template id="rowTemplate">
        <div class="medicamento-row">
            <div class="medicamento-col-nome">
                <select name="idMedicamentos[]" class="select-med">
                    <option value="">Selecione o Medicamento</option>
                    <?php foreach ($listaDeMedicamentos as $med): ?>
                        <option value="<?= htmlspecialchars($med['IdMedicamento']) ?>">
                            <?= htmlspecialchars($med['Nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="medicamento-col-dose">
                <input type="text" name="doses[]" placeholder="Dose" class="input-dose">
            </div>
            <button type="button" class="btn-remove-med" onclick="removerLinha(this)">X</button>
        </div>
    </template>

    <script>
        function adicionarMedicamento() {
            var container = document.getElementById('listaMedicamentos');
            var template = document.getElementById('rowTemplate');
            var clone = template.content.cloneNode(true);
            container.appendChild(clone);
        }

        function removerLinha(botao) {
            botao.parentElement.remove();
        }
    </script>
</body>

</html>