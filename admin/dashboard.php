<?php
// Página principal del administrador.
// Muestra información básica del sistema y el número de usuarios registrados.
require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../header.php';
require_once __DIR__ . '/header.php';

$usersCount = $users->get_total_users();
?>

<main>
    <div class="head-title">
        <div class="left">
            <h1>Escritorio</h1>
        </div>
    </div>

    <ul class="box-info">
        <li>
            <i class='bx bxs-calendar-check' ></i>
            <span class="text">
                <h3>1020</h3>
                <p>Asistencias realizadas</p>
            </span>
        </li>
        <li>
            <i class='bx bxs-group' ></i>
            <span class="text">
                <h3><?= htmlspecialchars($usersCount) ?></h3>
                <p>Usuarios</p>
            </span>
        </li>
        <li>
            <i class='bx bxs-group' ></i>
            <span class="text">
                <h3>2543</h3>
                <p>Cantidad de grupos creados</p>
            </span>
        </li>
    </ul>
</main>
</section>
<?php require_once __DIR__ . '/../footer.php'; ?>
