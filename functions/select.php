<?php
// Genera una tabla HTML con los usuarios registrados.
// Usa la clase User para obtener la lista, y muestra un mensaje si no puede conectarse a la DB.
require_once __DIR__ . '/../autoload.php';

try {
    $rows = $users->view_users();
} catch (RuntimeException $e) {
    // Mostrar mensaje de error amigable en la tabla cuando la DB no esté disponible
    echo '<div class="alert">No se puede acceder a la base de datos: ' . htmlspecialchars($e->getMessage()) . '</div>';
    return;
}

$output = '<table class="table table-striped table-sm">\n<thead>\n  <tr>\n    <th scope="col">ID</th>\n    <th scope="col">Nombre</th>\n    <th scope="col">Apellido</th>\n    <th scope="col">Email</th>\n    <th scope="col">Role</th>\n    <th scope="col">Estado</th>\n    <th scope="col">Acciones</th>\n  </tr>\n</thead>\n<tbody>\n';

foreach ($rows as $row) {
    $output .= '<tr>' .
        '<td>' . htmlspecialchars($row['user_id']) . '</td>' .
        '<td>' . htmlspecialchars($row['name_us']) . '</td>' .
        '<td>' . htmlspecialchars($row['user_lastname']) . '</td>' .
        '<td>' . htmlspecialchars($row['user_email']) . '</td>' .
        '<td>' . htmlspecialchars($row['role_name']) . '</td>' .
        '<td>' . htmlspecialchars($row['status_user']) . '</td>' .
        '<td><a href="../controller/delete_user.php?id=' . urlencode($row['user_id']) . '">Eliminar</a></td>' .
    '</tr>\n';
}

$output .= '</tbody>\n</table>\n';

echo $output;

?>