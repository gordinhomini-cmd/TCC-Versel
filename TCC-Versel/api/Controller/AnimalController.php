<?php
require_once __DIR__ . '/../DAO/animalDAO.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dao = new animalDAO();
    if (isset($_POST['IdAnimal']) && !empty($_POST['IdAnimal'])) {
        $dao->atualizarAnimal();
    } else {
        if (!empty($_POST['IdLote']) && !empty($_POST['NumBrinco']) && !empty($_POST['Tipo']) && !empty($_POST['Status'])) {
            $dao->cadastrarAnimal();
        } else {
            echo "<script>
                    alert('Preencha todos os campos obrigatórios!');
                    window.history.back();
                  </script>";
            exit;
        }
    }
} else {
    header("Location: ../View/cadastroAnimal.php");
    exit;
}
