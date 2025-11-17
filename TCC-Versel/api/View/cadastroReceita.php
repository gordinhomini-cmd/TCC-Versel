<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Receita</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    <main class="main-content">
        <div class="login-box" style="width:500px;">
            <h2>Cadastro de Receita</h2>
            <form method="post" action="../Controller/ReceitaController.php">

                <div class="input-group">
                    <label for="IdPropriedade">ID da Propriedade <span style="color:red;">*</span></label>
                    <input type="number" id="IdPropriedade" name="IdPropriedade" required min="1">
                    <small style="color: #666;">Digite o ID da propriedade</small>
                </div>

                <div class="input-group">
                    <label for="TipoReceita">Tipo de Receita <span style="color:red;">*</span></label>
                    <select id="TipoReceita" name="TipoReceita" required>
                        <option value="">Selecione o tipo</option>
                        <option value="Venda de Gado">Venda de Gado</option>
                        <option value="Venda de Leite">Venda de Leite</option>
                        <option value="Venda de Queijo">Venda de Queijo</option>
                        <option value="Aluguel de Pasto">Aluguel de Pasto</option>
                        <option value="Serviços Prestados">Serviços Prestados</option>
                        <option value="Outros">Outros</option>
                    </select>
                </div>

                <div class="input-group">
                    <label for="Valor">Valor (R$) <span style="color:red;">*</span></label>
                    <input type="number" id="Valor" name="Valor" step="0.01" min="0" required>
                </div>

                <div class="input-group">
                    <label for="Data">Data <span style="color:red;">*</span></label>
                    <input type="date" id="Data" name="Data" required>
                </div>

                <div class="input-group">
                    <label for="Descricao">Descrição</label>
                    <textarea id="Descricao" name="Descricao" rows="3" placeholder="Detalhes sobre a receita (opcional)"></textarea>
                </div>

                <button type="submit" class="btn">Cadastrar Receita</button>
            </form>
        </div>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>

</html>