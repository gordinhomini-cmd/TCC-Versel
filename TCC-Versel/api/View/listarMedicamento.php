<?php
include_once __DIR__ . '/../dao/medicamentoDAO.php';

/*
// Descomente se precisar de login
session_start();
if (!isset($_SESSION['IdUsuario'])) {
    header("Location: index.php");
    exit();
}
*/

$medicamentoDAO = new medicamentoDAO();
$medicamentos = $medicamentoDAO->listarTodosMedicamentos();
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Medicamentos Cadastrados</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/header.css">
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <main>
        <div class="containerInicial">
            <h2 class="titulo">Medicamentos Cadastrados</h2>
            <p class="titulo">Abaixo estão todos os medicamentos registrados.</p>
            <br>

            <?php if (count($medicamentos) > 0): ?>
                <table class="styled-table">
                    <thead>
                        <tr>
                            <th class="texodaboxtitulo">Nome</th>
                            <th class="texodaboxtitulo">Tipo</th>
                            <th class="texodaboxtitulo">Dosagem Padrão</th>
                            <th class="texodaboxtitulo">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($medicamentos as $med): ?>
                            <tr>
                                <td class="texodabox"><?= htmlspecialchars($med['Nome']) ?></td>
                                <td class="texodabox"><?= htmlspecialchars($med['Tipo']) ?></td>
                                <td class="texodabox">
                                    <?php
                                    $dose = htmlspecialchars($med['DosePadrao']);
                                    $unidade = htmlspecialchars($med['Unidade']);
                                    $pesoRef = htmlspecialchars($med['ReferenciaPeso']);

                                    if ($pesoRef > 0) {
                                        echo "$dose $unidade / $pesoRef kg";
                                    } else {
                                        echo "$dose $unidade (Dose Fixa)";
                                    }
                                    ?>
                                </td>
                                <td>
                                    <a href="formEditarMedicamento.php?id=<?= $med['IdMedicamento'] ?>" class="texodabox">Editar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Nenhum medicamento cadastrado até o momento.</p>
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