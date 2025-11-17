<?php
/*
// Descomente esta seção se precisar de login obrigatório
session_start();
if (!isset($_SESSION['IdUsuario'])) {
    header("Location: index.php");
    exit();
}
*/
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    <main>
        <div class="containerInicial">
            <h2 class="titulo">Central:</h2>
            <div class="botoes">
                <div class="linha">
                    <div class="menu"> <select onchange="if(this.value) window.location.href=this.value;">
                            <option selected disabled>Lotes</option>
                            <option value="cadastroLote.php" class="textodabox">Cadastrar Lote</option>
                            <!--<option value="editarLote.php" class="textodabox">Editar Lote</option> -->
                            <option value="listarLotes.php" class="textodabox">Ver Lotes</option>
                            <!--<option value="excluirLote.php" class="textodabox">Excluir Lote</option>-->
                        </select> </div>
                    <div class="menu"> <select onchange="if(this.value) window.location.href=this.value;">
                            <option selected disabled>Animais</option>
                            <option value="cadastroAnimal.php" class="textodabox">Cadastrar Animal</option>
                            <!--<option value="editarAnimal.php" class="textodabox">Editar Animal</option>-->
                            <option value="listarAnimais.php" class="textodabox">Ver Animais</option>
                            <!--<option value="excluirAnimal.php" class="textodabox">Excluir Animal</option>-->
                        </select> </div>
                </div>
                <div class="linha">
                    <div class="menu"> <select onchange="if(this.value) window.location.href=this.value;">
                            <option selected disabled>Finanças</option>
                            <option value="receitas.php" class="textodabox">Receitas</option>
                            <option value="despesas.php" class="textodabox">Despesas</option>
                            <option value="resumoFinanceiro.php" class="textodabox">Resumo Financeiro</option>
                        </select> </div>
                    <div class="menu"> <select onchange="if(this.value) window.location.href=this.value;">
                            <option selected disabled>Medicamentos</option>
                            <option value="cadastroMedicamento.php" class="textodabox">Cadastrar Medicamento</option>
                            <option value="listarMedicamento.php" class="textodabox">Consultar Medicamentos</option>
                        </select> </div>
                </div>

                <div class="linha">

                    <div class="menu"> <select onchange="if(this.value) window.location.href=this.value;">
                            <option selected disabled>Gráficos</option>
                            <option value="graficoProducao.php" class="textodabox">Desempenho Animal</option>
                            <option value="graficoFinanceiro.php" class="textodabox">Desempenho Financeiro</option>
                        </select> </div>
                </div>

            </div>
        </div>
    </main>

    <!--
    <script>
        function toggleDropdown() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        }
        window.onclick = function(event) {
            if (!event.target.matches('.user-name') && !event.target.matches('.user-name *')) {
                const dropdowns = document.getElementsByClassName('dropdown');
                for (let i = 0; i < dropdowns.length; i++) {
                    if (dropdowns[i].style.display === 'block') {
                        dropdowns[i].style.display = 'none';
                    }
                }
            }
        }
        document.querySelectorAll('.option-card').forEach(card => {
            card.addEventListener('click', () => {
                const url = card.getAttribute('data-url');
                if (url) {
                    window.location.href = url;
                }
            });
        });
    </script>
    -->
</body>

</html>
