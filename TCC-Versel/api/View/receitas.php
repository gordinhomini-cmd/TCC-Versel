<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receitas</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <div class="containerInicial">
        <h2>Receitas:</h2>
        <div class="menu-grid">
            <a href="cadastroReceita.php" class="menu-item-link">Cadastrar Receita</a>
            <a href="listarReceitas.php" class="menu-item-link">Ver Receitas</a>
        </div>
    </div>

    <?php // include __DIR__ . '/includes/footer.php'; ?>
</body>

</html>
