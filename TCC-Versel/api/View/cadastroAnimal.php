<?php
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
    <title>Cadastro de Animal</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <main class="main-content">
        <div class="login-box" style="width:500px;">
            <h2>Cadastro de Animal</h2>

            <form method="post" action="../Controller/AnimalController.php">

                <div class="input-group">
                    <label for="IdLote">Lote <span style="color:red;">*</span></label>
                    <select id="IdLote" name="IdLote" required>
                        <option value="" disabled selected>Selecione um lote (somente ativos)</option>
                        <?php foreach ($listaDeLotes as $lote): ?>
                            <option value="<?= htmlspecialchars($lote['IdLote']) ?>">
                                <?= htmlspecialchars($lote['Nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="input-group">
                    <label for="NumBrinco">Número do Brinco <span style="color:red;">*</span></label>
                    <input type="text" id="NumBrinco" name="NumBrinco" required>
                </div>

                <div class="input-group">
                    <label for="Tipo">Tipo <span style="color:red;">*</span></label>
                    <select id="Tipo" name="Tipo" required>
                        <option value="" disabled selected>Selecione o tipo</option>
                        <option value="Matriz">Matriz</option>
                        <option value="Bezerro">Bezerro</option>
                        <option value="Novilho(a)">Novilho(a)</option>
                        <option value="Boi">Boi</option>
                        <option value="Touro">Touro</option>
                    </select>
                </div>

                <div class="input-group">
                    <label for="Status">Status <span style="color:red;">*</span></label>
                    <select id="Status" name="Status" required>
                        <option value="" disabled selected>Selecione o Status do animal</option>
                        <option value="Ativo">Ativo</option>
                        <option value="Vendido">Vendido</option>
                        <option value="Morto(a)">Morto(a)</option>
                    </select>
                </div>

                <!-- <div class="input-group">
                    <label for="idPeso">ID do Peso (opcional)</label>
                    <input type="number" id="idPeso" name="idPeso">
                </div>
                -->
                <hr style="margin: 20px 0; border: 0; border-top: 1px solid #ccc;">

                <label style="font-weight: bold; color: #0b5e16; display:block; margin-bottom:10px;">Medicamentos Aplicados</label>

                <div id="listaMedicamentos">
                    <div class="medicamento-row" style="display: flex; gap: 10px; margin-bottom: 10px;">

                        <div style="flex: 2;">
                            <select name="idMedicamentos[]" class="select-med">
                                <option value="">Selecione o Medicamento</option>
                                <?php foreach ($listaDeMedicamentos as $med): ?>
                                    <option value="<?= htmlspecialchars($med['IdMedicamento']) ?>">
                                        <?= htmlspecialchars($med['Nome']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div style="flex: 1;">
                            <input type="text" name="doses[]" placeholder="Dose (doses padrão aplciadas)" class="input-dose">
                        </div>
                    </div>
                </div>

                <button type="button" onclick="adicionarMedicamento()"
                    style="background: #ccc; color: #333; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer; font-size: 0.9em; margin-bottom: 20px;">
                    + Adicionar Outro Medicamento
                </button>
                <button type="submit" class="btn-cadastro-animal">Cadastrar Animal</button>

            </form>
        </div>
    </main>

    <script>
        function adicionarMedicamento() {
            // Clona a primeira linha
            var container = document.getElementById('listaMedicamentos');
            var row = container.getElementsByClassName('medicamento-row')[0].cloneNode(true);

            // Limpa os valores do clone
            row.querySelector('.select-med').value = "";
            row.querySelector('.input-dose').value = "";

            // Adiciona ao final
            container.appendChild(row);
        }
    </script>
</body>

</html>