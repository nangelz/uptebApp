<?php
// Controlador que recibe preguntas de seguridad desde la configuración del usuario.
// Guarda las preguntas y respuestas asociadas al usuario conectado.
require_once __DIR__ . '/../autoload.php';

if (empty($_SESSION['userId'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$quest1 = $sanity->sanity($_POST['quest1'] ?? '');
$quest2 = $sanity->sanity($_POST['quest2'] ?? '');
$answer1 = $sanity->sanity($_POST['answer1'] ?? '');
$answer2 = $sanity->sanity($_POST['answer2'] ?? '');
$id = $_SESSION['userId'];

try {
    $users->add_quest($id, $quest1, $quest2, $answer1, $answer2);
    echo 'Preguntas registradas';
} catch (RuntimeException $e) {
    http_response_code(503);
    echo 'Servicio temporalmente no disponible: ' . htmlspecialchars($e->getMessage());
    exit;
} catch (Exception $e) {
    echo 'Lo siento, no se pudo hacer el registro';
}
