<header class="header">
    <!--
    <div class="logo">
        <div class="logo-topo">
           <img src="img/logo.png" alt="Logo" /> 
           <h1><span>Sistema de Monitoramento de Gado</span></h1>
        </div>
    </div>
    -->
    <h1>Sistema de Monitoramento de Gado</h1>
    <form action="logout.php" method="post">

        <button type="button" id="backButton" class="back-btn" onclick="window.history.back();">Voltar</button>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const backButton = document.getElementById("backButton");
                const currentPath = window.location.pathname;

                if (currentPath.endsWith("inicial.php") || currentPath === "/" || currentPath === "/inicial.html") {
                    backButton.style.display = "none";
                }
            });
        </script>

        <form action="logout.php" method="post" style="display:inline;">
            <button type="submit" class="logout-btn">Sair</button>
        </form>

        <!--
        <?php //if (isset($exibirUserMenu) && $exibirUserMenu): 
        ?>
            <div class="user-menu" style="position: absolute; top: 30px; right: 30px; cursor: pointer;">
                <div class="user-name" onclick="toggleDropdown()">
                    <i class="fas fa-user"></i> Olá, <?= htmlspecialchars($Nome) ?> <i class="fas fa-chevron-down"></i>
                </div>
                <div class="dropdown" id="userDropdown"
                    style="display:none; position:absolute; right:0; background:#fff; border:1px solid #ccc; border-radius:6px; box-shadow:0 4px 10px rgba(0,0,0,0.1); min-width:140px; z-index:100;">
                    <a href="logout.php"
                        style="display:block; padding:10px 15px; color:#333; font-weight:600; text-decoration:none;">Sair</a>
                </div>
            </div>
        <?php //endif; 
        ?>
        -->



</header>