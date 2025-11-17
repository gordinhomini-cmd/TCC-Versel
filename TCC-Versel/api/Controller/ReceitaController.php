<?php
require_once __DIR__ . '/../DAO/receitaDAO.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dao = new receitaDAO();

    if (isset($_POST['IdReceita']) && !empty($_POST['IdReceita'])) {
        $dao->atualizarReceita(); 
    } else {
        if (!empty($_POST['IdPropriedade']) && !empty($_POST['TipoReceita']) && !empty($_POST['Valor']) && !empty($_POST['Data'])) {
            $dao->cadastrarReceita();
        } else {
            echo "<script>
                    alert('Preencha todos os campos obrigatórios!');
                    window.history.back();
                  </script>";
            exit;
        }
    }
} else {
    header("Location: ../View/cadastroReceita.php");
    exit;
}
