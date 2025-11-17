<?php
include_once __DIR__ . '/../dao/animalDAO.php';

/*
// Descomente esta seção se precisar de login obrigatório
session_start();
if (!isset($_SESSION['IdUsuario'])) {
    header("Location: index.php");
    exit();
}
*/

$animalDAO = new animalDAO();
$animais = $animalDAO->listarTodosAnimais();
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Editar Animal</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/header.css">
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <main>
        <div class="containerInicial">
            <h2>Editar Animal</h2>
            <p>Selecione um animal da lista para editar.</p>
            <br>

            <?php if (count($animais) > 0): ?>
                <table class="styled-table">
                    <thead>
                        <tr>
                            <th>Nome do Lote</th>
                            <th>Brinco</th>
                            <th>Tipo</th>
                            <th>Medicamentos</th>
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
                                            <li><?= htmlspecialchars($medicamentoNome) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </td>
                                <td>
                                    <a href="formEditarAnimal.php?id=<?= $animal['IdAnimal'] ?>">Editar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Nenhum animal cadastrado até o momento.</p>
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