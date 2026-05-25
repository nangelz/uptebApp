<?php
// Página de configuración del administrador.
// Permite actualizar preguntas de seguridad y datos de perfil.
require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../header.php';
require_once __DIR__ . '/header.php';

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
    echo '<div class="alert">No se puede cargar la configuración: ' . htmlspecialchars($errorMessage ?: 'Usuario no autenticado') . '</div>';
    require_once __DIR__ . '/../footer.php';
    exit;
}
?>
<main>
    <div class="head-title">
        <div class="left">
            <h1>Configuraciones.</h1>
        </div>
    </div>

    <div class="table-data">
        <div class="order">
            <div class="head">
                <h3>Preguntas de seguridad</h3>
            </div>
            <form action="../controller/register_quest.php" method="POST" class="answer-security-form">
                <input type="hidden" name="id" value="<?= $user['user_id'] ?>" />
                <div class="input-field">
                    <label>Pregunta 1</label>
                    <select name="quest1" id="quest1">
                        <option value="comida favorita">¿Cual es tu comida favorita?</option>
                        <option value="color favorito">¿Cual es tu color favorito?</option>
                        <option value="pelicula favorita">¿Cual es tu pelicula favorita?</option>
                        <option value="cancion favorita">¿Cual es tu cancion favorita?</option>
                    </select>
                </div>
                <div class="input-field">
                    <label>Respuesta 1</label>
                    <input type="text" name="answer1" placeholder="Respuesta 1" required />
                </div>
                <div class="input-field">
                    <label>Pregunta 2</label>
                    <select name="quest2" id="quest2">
                        <option value="comida favorita">¿Cual es tu comida favorita?</option>
                        <option value="color favorito">¿Cual es tu color favorito?</option>
                        <option value="pelicula favorita">¿Cual es tu pelicula favorita?</option>
                        <option value="cancion favorita">¿Cual es tu cancion favorita?</option>
                    </select>
                </div>
                <div class="input-field">
                    <label>Respuesta 2</label>
                    <input type="text" name="answer2" placeholder="Respuesta 2" required />
                </div>
                <button type="submit">Guardar cambios</button>
            </form>
        </div>
        <div class="todo">
            <div class="head">
                <h3>Datos de perfil</h3>
            </div>
            <form action="../controller/update_user.php" method="post">
                <input type="hidden" name="id" value="<?= $user['user_id'] ?>" />
                <input type="hidden" name="role_name" value="<?= $user['role_id'] ?>" />
                <input type="hidden" name="return_url" value="../admin/settings.php" />
                <div class="input-field">
                    <label for="username">Usuario:</label>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required />
                </div>
                <div class="input-field">
                    <label for="name">Nombre:</label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name_us']) ?>" required />
                </div>
                <div class="input-field">
                    <label for="lastname">Apellido:</label>
                    <input type="text" id="lastname" name="lastname" value="<?= htmlspecialchars($user['user_lastname']) ?>" required />
                </div>
                <div class="input-field">
                    <label for="email">Correo electrónico:</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['user_email']) ?>" required />
                </div>
                <div class="input-field">
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" placeholder="Nueva contraseña (opcional)" />
                </div>
                <button type="submit">Guardar cambios</button>
            </form>
        </div>
    </div>
</main>
</section>
<?php require_once __DIR__ . '/../footer.php'; ?>
