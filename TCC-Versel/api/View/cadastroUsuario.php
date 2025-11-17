<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include_once __DIR__ . '/../DAO/cadastroUsuarioDAO.php';
    $dao = new cadastroUsuarioDAO();
    $dao->cadastrar();
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar-se</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <!-- Esquerda -->
        <div class="left">
            <h1>Cadastro de<br>Novo Usuário</h1>
        </div>

        <!-- Direita -->
        <div class="right">
            <div class="login-box">
                <h2>Cadastro</h2>
                <form method="post" action="">
                    <div class="input-group">
                        <label for="nome">Nome completo:</label>
                        <input type="text" id="Nome" name="Nome" required>
                    </div>
                    <!--
                    <div class="input-group">
                        <label for="E-mail">E-mail:</label>
                        <input type="text" id="E-mail" name="E-mail" required>
                    </div>
                    -->
                    <div class="input-group">
                        <label for="usuario">Usuário:</label>
                        <input type="text" id="Usuario" name="Usuario" required>
                    </div>
                    <div class="input-group">
                        <label for="senha">Senha:</label>
                        <input type="password" id="Senha" name="Senha" required>
                    </div>
                    <button type="submit" class="btn">Cadastrar</button>
                </form>
                <div class="links">
                    <a href="index.php">Voltar</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>