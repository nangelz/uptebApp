<?php
// Página de perfil del usuario.
// Muestra información del usuario conectado, como nombre y rol.
require_once __DIR__ . '/../headeriu.php';

$errorMessage = null;
$user = null;

try {
    if (!empty($_SESSION['userId'])) {
        $user = $users->view_user($_SESSION['userId']);
    }
} catch (RuntimeException $e) {
    $errorMessage = $e->getMessage();
}

if (!$user) {
    echo '<div class="alert">No se puede cargar el perfil: ' . htmlspecialchars($errorMessage ?: 'Usuario no autenticado') . '</div>';
    require_once __DIR__ . '/../user/footer.php';
    exit;
}
?>
<main>
    <div class="container">
        <section class="carta">
            <img src="<?= BASE_URL ?>/assets/img/log.svg" alt="Foto de perfil" class="fotoPerfil">
            <h2><?= htmlspecialchars($user['name_us'] . ' ' . $user['user_lastname']) ?></h2>
            <p><?= htmlspecialchars($user['role_name']) ?></p>
            <section class="info">
                <div>Ciudad</div>
                <div>Enviar mensaje</div>
            </section>
            <section class="influencia">
                <div>8,000</div>
                <div>Seguidores</div>
                <div>1,000</div>
                <div>Seguidos</div>
            </section>
            <section class="boton">
                <button id="botonSeguir">Seguir</button>
            </section>
        </section>
    </div>
</main>
<?php require_once __DIR__ . '/../user/footer.php'; ?>
