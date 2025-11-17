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

if (!isset($_GET['id'])) {
    header("Location: editarLote.php");
    exit;
}

$loteDAO = new loteDAO();
$lote = $loteDAO->buscarLotePorId($_GET['id']);

if (!$lote) {
    header("Location: editarLote.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Lote</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <main class="main-content">
        <div class="login-box" style="width:400px;">
            <h2>Editando Lote: <?= htmlspecialchars($lote['Nome']) ?></h2>

            <form method="post" action="../Controller/LoteController.php">

                <input type="hidden" name="IdLote" value="<?= htmlspecialchars($lote['IdLote']) ?>">
                <input type="hidden" name="IdPropriedade" value="<?= htmlspecialchars($lote['IdPropriedade']) ?>">

                <div class="input-group">
                    <label for="Nome">Nome do lote: <span style="color:red;">*</span></label>
                    <input type="text" id="Nome" name="Nome" required value="<?= htmlspecialchars($lote['Nome']) ?>">
                </div>

                <div class="input-group">
                    <label for="Status">Status: <span style="color:red;">*</span></label>
                    <select id="Status" name="Status" required>
                        <option value="Ativo" <?= ($lote['Status'] == 'Ativo') ? 'selected' : ''; ?>>Ativo</option>
                        <option value="Vendido" <?= ($lote['Status'] == 'Vendido') ? 'selected' : ''; ?>>Vendido</option>
                    </select>
                </div>

                <button type="submit" class="btn-cadastro-lote">Salvar Alterações</button>

            </form>
        </div>
    </main>
</body>

</html>
