<?php
include_once __DIR__ . '/../DAO/receitaDAO.php';

if (!isset($_GET['id'])) {
    header("Location: listarReceitas.php");
    exit;
}

$dao = new receitaDAO();
$receita = $dao->buscarReceitaPorId($_GET['id']);

if (!$receita) {
    header("Location: listarReceitas.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Receita</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <main class="main-content">
        <div class="login-box" style="width:500px;">
            <h2>Editar Receita</h2>

            <form method="post" action="../Controller/ReceitaController.php">
                
                <input type="hidden" name="IdReceita" value="<?= htmlspecialchars($receita['IdReceita']) ?>">

                <div class="input-group">
                    <label for="IdPropriedade">ID da Propriedade <span style="color:red;">*</span></label>
                    <input type="number" id="IdPropriedade" name="IdPropriedade" required min="1" value="<?= htmlspecialchars($receita['IdPropriedade']) ?>">
                </div>

                <div class="input-group">
                    <label for="TipoReceita">Tipo de Receita <span style="color:red;">*</span></label>
                    <select id="TipoReceita" name="TipoReceita" required>
                        <option value="">Selecione o tipo</option>
                        <option value="Venda de Gado" <?= ($receita['TipoReceita'] == 'Venda de Gado') ? 'selected' : '' ?>>Venda de Gado</option>
                        <option value="Venda de Leite" <?= ($receita['TipoReceita'] == 'Venda de Leite') ? 'selected' : '' ?>>Venda de Leite</option>
                        <option value="Venda de Queijo" <?= ($receita['TipoReceita'] == 'Venda de Queijo') ? 'selected' : '' ?>>Venda de Queijo</option>
                        <option value="Aluguel de Pasto" <?= ($receita['TipoReceita'] == 'Aluguel de Pasto') ? 'selected' : '' ?>>Aluguel de Pasto</option>
                        <option value="Serviços Prestados" <?= ($receita['TipoReceita'] == 'Serviços Prestados') ? 'selected' : '' ?>>Serviços Prestados</option>
                        <option value="Outros" <?= ($receita['TipoReceita'] == 'Outros') ? 'selected' : '' ?>>Outros</option>
                    </select>
                </div>

                <div class="input-group">
                    <label for="Valor">Valor (R$) <span style="color:red;">*</span></label>
                    <input type="number" id="Valor" name="Valor" step="0.01" min="0" required value="<?= htmlspecialchars($receita['Valor']) ?>">
                </div>

                <div class="input-group">
                    <label for="Data">Data <span style="color:red;">*</span></label>
                    <input type="date" id="Data" name="Data" required value="<?= htmlspecialchars($receita['Data']) ?>">
                </div>

                <div class="input-group">
                    <label for="Descricao">Descrição</label>
                    <textarea id="Descricao" name="Descricao" rows="3" placeholder="Detalhes sobre a receita (opcional)"><?= htmlspecialchars($receita['Descricao'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn">Salvar Alterações</button>
            </form>

            <div style="margin-top: 15px;">
                <a href="listarReceitas.php" class="btn" style="background-color: #6c757d;">Voltar</a>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>

</html>