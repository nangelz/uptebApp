<?php
// Controlador simple para mostrar los datos del usuario actual.
// Actualmente carga la información del usuario conectado y puede usarse en otras páginas.
require_once __DIR__ . '/../autoload.php';

if (empty($_SESSION['userId'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$users->view_user($_SESSION['userId']);

