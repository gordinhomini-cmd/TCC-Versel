<?php
require_once __DIR__ . '/../DAO/loteDAO.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dao = new loteDAO();
    if (isset($_POST['IdLote']) && !empty($_POST['IdLote'])) {
        $dao->atualizarLote();
    } else {
        if (!empty($_POST['IdPropriedade'])) {
            $dao->cadastrarLote();
        } else {
            echo "<script>
                    alert('Preencha todos os campos obrigatórios!');
                    window.history.back();
                  </script>";
            exit;
        }
    }
} else {
    header("Location: ../View/cadastroLote.php");
    exit;
}
