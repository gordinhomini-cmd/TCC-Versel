<?php
require_once __DIR__ . '/../DAO/medicamentoDAO.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dao = new medicamentoDAO();

    if (isset($_POST['IdMedicamento']) && !empty($_POST['IdMedicamento'])) {
        $dao->atualizarMedicamento(); 
    
    } else {
        if (!empty($_POST['Tipo']) && !empty($_POST['Nome']) && isset($_POST['DosePadrao']) && !empty($_POST['Unidade'])) {
            $dao->cadastrarMedicamento();
        } else {
            echo "<script>
                    alert('Preencha todos os campos obrigatórios!');
                    window.history.back();
                  </script>";
            exit;
        }
    }
} else {
    header("Location: ../View/cadastroMedicamento.php");
    exit;
}