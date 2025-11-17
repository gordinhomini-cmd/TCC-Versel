<?php
include_once __DIR__ . '/../dao/medicamentoDAO.php';

$medicamentoDAO = new medicamentoDAO();
$listaDeMedicamentos = $medicamentoDAO->listarNomesMedicamentos();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro de Lote</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    <main class="main-content">
        <div class="login-box" style="width:500px;">
            <h2>Cadastro de Lote</h2>
            <form method="post" action="../Controller/LoteController.php">

                <div class="input-group">
                    <label for="IdPropriedade">ID da Propriedade <span style="color:red;">*</span></label>
                    <input type="number" id="IdPropriedade" name="IdPropriedade" required min="1">
                </div>

                <div class="input-group">
                    <label for="Nome">Nome do Lote (Ex: Piquete 01) <span style="color:red;">*</span></label>
                    <input type="text" id="Nome" name="Nome" required>
                </div>

                <div class="input-group">
                    <label for="Status">Status <span style="color:red;">*</span></label>
                    <select id="Status" name="Status" required>
                        <option value="Ativo" selected>Ativo</option>
                        <option value="Vendido">Vendido</option>
                    </select>
                </div>

                <hr style="border: 0; border-top: 1px solid #ddd; margin: 25px 0;">
                <label style="display: block; margin-bottom: 15px; font-weight: bold; color: #0b5e16;">
                    Medicamentos para o Lote (Opcional)
                </label>
                <small style="color: #666; margin-bottom: 15px; display: block;">
                    Os medicamentos selecionados serão aplicados automaticamente a todos os animais cadastrados neste lote.
                </small>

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
                            <input type="text" name="doses[]" placeholder="Dose (doses padrão aplicadas)" class="input-dose">
                        </div>
                    </div>
                </div>

                <button type="button" onclick="adicionarMedicamento()"
                    style="background: #ccc; color: #333; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer; font-size: 0.9em; margin-bottom: 20px;">
                    + Adicionar Outro Medicamento
                </button>

                <button type="submit" class="btn-cadastro-lote">Cadastrar Lote</button>
            </form>
        </div>
    </main>

    <script>
        function adicionarMedicamento() {
            var container = document.getElementById('listaMedicamentos');
            var row = container.getElementsByClassName('medicamento-row')[0].cloneNode(true);

            row.querySelector('.select-med').value = "";
            row.querySelector('.input-dose').value = "";

            container.appendChild(row);
        }
    </script>
</body>

</html>