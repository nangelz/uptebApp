<?php
// Controlador para cerrar la sesión del usuario.
// Destruye la sesión y redirige a la página de inicio.
require_once __DIR__ . '/../autoload.php';

if (!empty($_SESSION['logged'])) {
    $session->destroySession();
    $logout->logout();
} else {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}
