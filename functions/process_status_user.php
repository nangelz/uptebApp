<?php
// Archivo que recibe el cambio de estado de un usuario desde el panel de administración.
// Actualiza si el usuario está activo o inactivo en la base de datos.
require_once __DIR__ . '/../autoload.php';

$id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
$new_status = isset($_POST['status']) && ($_POST['status'] === 'on' || $_POST['status'] === '1') ? 'activo' : 'inactivo';

if ($id) {
    try {
        $users->set_status($id, $new_status);
    } catch (RuntimeException $e) {
        http_response_code(503);
        echo 'Servicio temporalmente no disponible: ' . htmlspecialchars($e->getMessage());
        exit;
    } catch (Exception $e) {
        header('Location: ' . BASE_URL . '/admin/users.php');
        exit;
    }
}

header('Location: ' . BASE_URL . '/admin/users.php');
exit;
