<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  include_once __DIR__ . '/../DAO/loginDAO.php';
  $dao = new loginDAO();
  $dao->login();
  exit;
}

if (isset($_SESSION['erro_login'])) {
  $erro = $_SESSION['erro_login'];
  unset($_SESSION['erro_login']);
  $erro = "Usuário ou senha inválidos.";
}

if (isset($_GET['erro'])) {
  $erro = "Usuário ou senha inválidos.";
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistema de Monitoramento de Gado</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <div class="container">
    <!-- esquerda -->
    <div class="left">
      <h1>Sistema de<br>Monitoramento<br>de Gado</h1>
    </div>

    <!-- direita -->
    <div class="right">
      <div class="login-box">
        <h2>Login</h2>
        <form method="post" action="">
          <div class="input-group">
            <label for="usuario">Usuário:</label>
            <input type="text" id="usuario" name="usuario" required>
          </div>
          <div class="input-group">
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>
          </div>
          <button type="submit" class="btn">Entrar</button>
        </form>
        <div class="links">
          <a href="#">Esqueceu a senha?</a>
          <a href="cadastroUsuario.php">Cadastre-se</a>
        </div>
      </div>
    </div>
  </div>
</body>

</html>