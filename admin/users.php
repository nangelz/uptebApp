<?php
// Página de administración que muestra la lista de usuarios.
// Permite al administrador activar o desactivar cuentas y editar o eliminar usuarios.
require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../header.php';
require_once __DIR__ . '/header.php';
?>
<main>
    <div class="table-data">
        <div class="order">
            <div class="head">
                <h1 class="h2">Usuarios</h1>
                <i class='bx bx-search'></i>
                <i class='bx bx-filter'></i>
            </div>
            <table>
                <thead>
                    <tr>
                        <th></th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    try {
                        $rows = $users->view_users();
                    } catch (RuntimeException $e) {
                        echo '<tr><td colspan="7">No se puede acceder a la base de datos: ' . htmlspecialchars($e->getMessage()) . '</td></tr>';
                        $rows = [];
                    }

                    foreach ($rows as $row): ?>
                    <tr>
                        <td><input type="hidden" value="<?= $row['user_id'] ?>" name="id" /></td>
                        <td><?= htmlspecialchars($row['name_us']) ?></td>
                        <td><?= htmlspecialchars($row['user_lastname']) ?></td>
                        <td><?= htmlspecialchars($row['user_email']) ?></td>
                        <td><?= htmlspecialchars($row['role_name']) ?></td>
                        <td>
                            <form id="estadoForm<?= $row['user_id'] ?>" action="../functions/process_status_user.php" method="POST">
                                <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
                                <input class="switch" type="checkbox" id="estadoCheckbox<?= $row['user_id'] ?>" name="status" <?= ($row['status_user'] === 'activo') ? 'checked' : '' ?> >
                            </form>
                        </td>
                        <td>
                            <a href="../controller/delete_user.php?id=<?= $row['user_id'] ?>" title="Eliminar"><img src="<?= BASE_URL ?>/assets/img/icons8-delete-100.png" alt="Eliminar"></a>
                            <a href="editar.php?id=<?= $row['user_id'] ?>" title="Editar"><img src="<?= BASE_URL ?>/assets/img/icons8-actualizar-16.png" alt="Editar"></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</section>
<script>
    document.querySelectorAll('[id^="estadoCheckbox"]').forEach(function(checkbox) {
        checkbox.addEventListener('click', function() {
            var form = document.getElementById('estadoForm' + this.id.replace('estadoCheckbox', ''));
            if (form) {
                form.submit();
                this.disabled = true;
            }
        });
    });
</script>
<?php require_once __DIR__ . '/../footer.php'; ?>
