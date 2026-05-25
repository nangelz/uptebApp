<?php
// Controlador que recibe el formulario de registro del usuario.
// Limpia los datos, encripta la contraseña y guarda la información en la base de datos.
require_once __DIR__ . '/../autoload.php';

$name = $sanity->sanity($_POST['name'] ?? '');
$lastname = $sanity->sanity($_POST['lastname'] ?? '');
$username = $sanity->sanity($_POST['username'] ?? '');
$email = $sanity->sanity($_POST['email'] ?? '');
$password = $sanity->sanity($_POST['password'] ?? '');

$hashedPassword = $sanity->encriptar_pass($password);
$role = 2;

try {
    $users->add_user($username, $role, $email, $hashedPassword);
    $users->add_infouser($name, $lastname);
    echo "<script>alert('Usuario registrado');window.location = '../index.php';</script>";
} catch (RuntimeException $e) {
    http_response_code(503);
    echo 'Servicio temporalmente no disponible: ' . htmlspecialchars($e->getMessage());
    exit;
} catch (Exception $e) {
    echo "<script>alert('No se pudo Registrar el usuario');window.location = '../index.php';</script>";
}
