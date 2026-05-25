<?php
/**
 * Controlador para eliminar un usuario.
 * Requiere parámetro GET `id` y solo permite ejecución por usuario autenticado.
 */
require_once __DIR__ . '/../autoload.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['userId'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$redirect = BASE_URL . '/admin/users.php';

if (!$id) {
    header('Location: ' . $redirect);
    exit;
}

try {
    $users->delete_user($id);
    header('Location: ' . $redirect);
    exit;
} catch (RuntimeException $e) {
    http_response_code(503);
    echo 'Servicio temporalmente no disponible: ' . htmlspecialchars($e->getMessage());
    exit;
} catch (PDOException $e) {
    http_response_code(503);
    echo 'Servicio temporalmente no disponible (error DB): ' . htmlspecialchars($e->getMessage());
    exit;
} catch (Exception $e) {
    header('Location: ' . $redirect);
    exit;
}
