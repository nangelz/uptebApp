<?php
// Página de edición de usuario para el administrador.
// Carga los datos del usuario solicitado y muestra un formulario para actualizar su información.
require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../header.php';
require_once __DIR__ . '/header.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$errorMessage = null;
$user = null;

try {
    if ($id) {
        $user = $users->view_user($id);
    }
} catch (RuntimeException $e) {
    $errorMessage = $e->getMessage();
}

if (!$id || !$user) {
    if ($errorMessage) {
        echo '<div class="alert">No se puede cargar el usuario: ' . htmlspecialchars($errorMessage) . '</div>';
        require_once __DIR__ . '/../footer.php';
        exit;
    }

    header('Location: ../admin/users.php');
    exit;
}
?>
<main>
    <div class="container">
      <div id="App" class="row pt-5">
        <div class="col-md-4">
          <div class="card">
            <div class="card-header">
              <h4>Editar usuario</h4>
            </div>
            <form action="../controller/update_user.php" method="post" class="card-body">
              <input type="hidden" name="id" value="<?= $user['user_id'] ?>" />
              <input type="hidden" name="role_name" value="<?= $user['role_id'] ?>" />
              <input type="hidden" name="return_url" value="../admin/users.php" />
              <div class="form-group">
                <input type="text" name="username" placeholder="nombre de usuario" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" />
              </div>
              <div class="form-group">
                <input type="text" name="name" placeholder="nombre" class="form-control" value="<?= htmlspecialchars($user['name_us']) ?>" />
              </div>
              <div class="form-group">
                <input type="text" name="lastname" placeholder="Apellido" class="form-control" value="<?= htmlspecialchars($user['user_lastname']) ?>" />
              </div>
              <div class="form-group">
                <input type="password" name="password" placeholder="Nueva contraseña (opcional)" class="form-control" />
              </div>
              <div class="form-group">
                <input type="email" name="email" placeholder="Correo electronico" class="form-control" value="<?= htmlspecialchars($user['user_email']) ?>" />
              </div>
              <div class="form-group">
                <select name="role_name" class="form-control">
                  <option value="1" <?= $user['role_id'] == 1 ? 'selected' : '' ?>>Administrador</option>
                  <option value="2" <?= $user['role_id'] == 2 ? 'selected' : '' ?>>Usuario</option>
                </select>
              </div>
              <input type="submit" value="Actualizar" class="btn btn-primary btn-block" />
            </form>
          </div>
        </div>
      </div>
    </div>
</main>
</section>
<?php require_once __DIR__ . '/../footer.php'; ?>
