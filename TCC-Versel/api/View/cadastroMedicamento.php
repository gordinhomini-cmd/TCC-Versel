<?php
/*
// Descomente esta seção se precisar de login obrigatório
session_start();
if (!isset($_SESSION['IdUsuario'])) {
    header("Location: index.php");
    exit();
}
*/
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro de Medicamento</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    <main class="main-content">
        <div class="login-box" style="width:400px;">
            <h2>Cadastro de Medicamento</h2>
            
           <form method="post" action="../Controller/MedicamentoController.php">

                <div class="input-group">
                    <label for="Nome">Nome do Medicamento <span style="color:red;">*</span></label>
                    <input type="text" id="Nome" name="Nome" required>
                </div>

                <div class="input-group">
                    <label for="Tipo">Tipo <span style="color:red;">*</span></label>
                    <select id="Tipo" name="Tipo" required>
                        <option value="" disabled selected>Selecione o tipo</option>
                        <option value="Antibiótico">Antibiótico</option>
                        <option value="Anti-inflamatório">Anti-inflamatório</option>
                        <option value="Antiparasitário">Antiparasitário (Vermífugo)</option>
                        <option value="Endectocidas">Endectocidas (pour-on)</option>
                        <option value="Suplemento">Suplemento / Vitamina</option>
                        <option value="Hormônios">Hormônios</option>
                        <option value="Analgésicos">Analgésicos</option>
                        <option value="Vacina">Vacina</option>
                    </select>
                </div>
                
                <hr style="border: 0; border-top: 1px solid #ddd; margin: 25px 0;">
                <label style="display: block; margin-bottom: 15px; font-weight: bold; color: #0b5e16; text-align: left;">Dosagem Padrão</label>

                <div class="input-group">
                    <label for="DosePadrao">Dose <span style="color:red;">*</span></label>
                    <input type="number" step="0.01" id="DosePadrao" name="DosePadrao" required placeholder="Ex: 1">
                </div>
                
                <div class="input-group">
                    <label for="Unidade">Unidade <span style="color:red;">*</span></label>
                    <select id="Unidade" name="Unidade" required>
                        <option value="ml">ml (mililitro)</option>
                        <option value="mg">mg (miligrama)</option>
                        <option value="comp">comp (comprimido)</option>
                    </select>
                </div>

                <div class="input-group">
                    <label for="ReferenciaPeso">Para cada (kg) - (Deixe 0 ou em branco se for dose fixa)</label>
                    <input type="number" step="0.01" id="ReferenciaPeso" name="ReferenciaPeso" placeholder="Ex: 50">
                </div>

                <button type="submit" class="btn-cadastro-lote">Cadastrar</button>
            </form>
        </div>
    </main>
</body>

</html>