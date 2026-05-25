<?php
// Encabezado para el panel de administración.
// Comprueba que el usuario exista y tenga rol administrador antes de mostrar el menú.
if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../autoload.php';
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['username']) || $_SESSION['role_id'] != 1) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}
?>
</head>
<body>

    <!-- SIDEBAR -->
    <section id="sidebar">
        <a href="#" class="brand">
            <i class="bx"><img src="<?= BASE_URL ?>/assets/img/upteb.svg" alt="upteb.svg" width="30" height="30"></i>
            <span class="text">UPTEBapp</span>
        </a>
        <ul class="side-menu top">
            <li class="item-menu">
                <a href="dashboard.php">
                    <i class='bx bxs-dashboard' ></i>
                    <span class="text">Inicio</span>
                </a>
            </li>
            <li class="item-menu">
                <a href="users.php">
                    <i class='bx bxs-group'></i>
                    <span class="text">Usuarios</span>
                </a>
            </li>
            <li class="item-menu">
                <a href="stast.php">
                    <i class='bx bxs-doughnut-chart' ></i>
                    <span class="text">Estadisticas</span>
                </a>
            </li>
            <li class="item-menu">
                <a href="database.php">
                    <i class='bx bxs-data' ></i>
                    <span class="text">Base de datos</span>
                </a>
            </li>
        </ul>
        <ul class="side-menu">
            <li class="item-menu">
                <a href="settings.php">
                    <i class='bx bxs-cog' ></i>
                    <span class="text">Configuraciones</span>
                </a>
            </li>
            <li class="item-menu">
                <a href="../controller/logout.php" class="logout">
                    <i class='bx bxs-log-out-circle' ></i>
                    <span class="text">Salir</span>
                </a>
            </li>
        </ul>
    </section>
    <!-- SIDEBAR -->

    <!-- CONTENT -->
    <section id="content">
        <!-- NAVBAR -->
        <nav>
            <i class='bx bx-menu' ></i>
            <form action="#">
                <div class="form-input">
                    <input type="search" placeholder="Buscar...">
                    <button type="submit" class="search-btn"><i class='bx bx-search' ></i></button>
                </div>
            </form>
            <input type="checkbox" id="switch-mode" hidden>
            <label for="switch-mode" class="switch-mode"></label>
            <a href="perfil.php" class="profile">
                <img src="<?= BASE_URL ?>/assets/img/upteb.svg">
            </a>
        </nav>
        <!-- NAVBAR -->
