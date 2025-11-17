<?php
include_once __DIR__ . '/../dao/loteDAO.php';

/*
session_start();
if (!isset($_SESSION['IdUsuario'])) {
    header("Location: index.php");
    exit();
}
*/

$loteDAO = new loteDAO();
$lotes = $loteDAO->listarTodosLotes();
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>SeTEIC - Editar Lote</title>
    <link rel="stylesheet" href="css/style.css">

</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <main>
        <div class="containerInicial">
            <h2>Editar Lote</h2>
            <p>Selecione um lote para editar.</p>
            <br>

            <?php if (count($lotes) > 0): ?>
                <table class="styled-table">
                    <thead>
                        <tr>
                            <th>Nome do Lote</th>
                            <th>Nome da Propriedade</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lotes as $lote): ?>
                            <tr>
                                <td><?= htmlspecialchars($lote['NomeLote']) ?></td>
                                <td><?= htmlspecialchars($lote['NomeFazenda']) ?></td>
                                <td>
                                    <a href="formEditarLote.php?id=<?= $lote['IdLote'] ?>" class="btn-action-edit">Editar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Nenhum lote cadastrado até o momento.</p>
            <?php endif; ?>

            <br>
            <div class="links">
                <a href="inicial.php">Voltar</a>
            </div>
        </div>
    </main>

    <? //php include __DIR__ . '/includes/footer.php'; 
    ?>
</body>

</html>