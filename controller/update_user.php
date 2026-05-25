<?php
/**
 * Controlador para actualizar datos de usuario.
 * Valida entrada, realiza autorización mínima y delega en la clase User para la persistencia.
 */
require_once __DIR__ . '/../autoload.php';

// Verificar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Reglas de autorización: debe existir sesión
if (empty($_SESSION['userId'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

// Recolectar y sanitizar datos de entrada
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$username = $sanity->sanity($_POST['username'] ?? '');
$name = $sanity->sanity($_POST['name'] ?? '');
$lastname = $sanity->sanity($_POST['lastname'] ?? '');
$password = $_POST['password'] ?? null; // no sanear para permitir hash seguro
$email = $sanity->sanity($_POST['email'] ?? '');
$role = filter_input(INPUT_POST, 'role_name', FILTER_VALIDATE_INT) ?: 2;
$return_url = $_POST['return_url'] ?? (BASE_URL . '/admin/users.php');

if (!$id || empty($username) || empty($email)) {
    // Entrada inválida
    header('Location: ' . $return_url);
    exit;
}

try {
    // Usar el proxy perezoso del bootstrap para manejar fallos de DB.
    $users->update_user($id, $username, $email, $role, $name, $lastname, $password);

    header('Location: ' . $return_url);
    exit;
} catch (RuntimeException $e) {
    // Mensaje claro cuando la DB no está disponible o está en modo degradado
    http_response_code(503);
    echo 'Servicio temporalmente no disponible: ' . htmlspecialchars($e->getMessage());
    exit;
} catch (PDOException $e) {
    http_response_code(503);
    echo 'Servicio temporalmente no disponible (error DB): ' . htmlspecialchars($e->getMessage());
    exit;
} catch (Exception $e) {
    header('Location: ' . $return_url);
    exit;
}
