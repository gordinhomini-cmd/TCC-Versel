<?php
require_once __DIR__ . '/../DAO/gastoDAO.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dao = new gastoDAO();

    if (isset($_POST['IdGasto']) && !empty($_POST['IdGasto'])) {
        $dao->atualizarGasto(); 
    } else {
        if (!empty($_POST['IdPropriedade']) && !empty($_POST['TipoGasto']) && !empty($_POST['Valor']) && !empty($_POST['Data'])) {
            $dao->cadastrarGasto();
        } else {
            echo "<script>
                    alert('Preencha todos os campos obrigatórios!');
                    window.history.back();
                  </script>";
            exit;
        }
    }
} else {
    header("Location: ../View/cadastroGasto.php");
    exit;
}
