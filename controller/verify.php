<?php
// Controlador que recibe el formulario de inicio de sesión.
// Usa la clase de seguridad para validar usuario y contraseña.
require_once __DIR__ . '/../autoload.php';

$username = $sanity->sanity($_POST['username'] ?? '');
$password = $sanity->sanity($_POST['password'] ?? '');

try {
    $security->login($username, $password);
} catch (RuntimeException $e) {
    http_response_code(503);
    echo 'Servicio temporalmente no disponible: ' . htmlspecialchars($e->getMessage());
    exit;
} catch (Exception $e) {
    echo 'Ocurrió un error en el inicio de sesión';
    exit;
}
