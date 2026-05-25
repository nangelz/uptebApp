<?php
// Encabezado para usuarios normales registrados.
// Comprueba si el usuario ha iniciado sesión y redirige si no está autenticado.
require_once __DIR__ . '/autoload.php';

if (empty($_SESSION['username'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

if ($_SESSION['role_id'] == 1) {
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
    exit;
}

if ($_SESSION['role_id'] != 2) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>uptebApp</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style2.css">
    <style>
        .archivo-div { cursor: pointer; padding: 10px; width: 90%; border: 1px solid #ccc; margin-bottom: 15px; margin-top: 15px; background-color: white; }
        .objeto-tabla { width: 100%; border-collapse: collapse; }
        .objeto-tabla th, .objeto-tabla td { padding: 8px; border-bottom: 1px solid #ddd; text-align: left; }
        .objeto-tabla th { background-color: #f2f2f2; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); }
        .modal-content { background-color: #fff; max-width: 430px; margin: 80px auto; padding: 20px; border-radius: 5px; }
        .close-button { float: right; cursor: pointer; }
        dialog { width: 80%; max-width: 400px; padding: 20px; background-color: #f9f9f9; border: 1px solid #ccc; border-radius: 5px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); }
    </style>

    <script
      src="https://kit.fontawesome.com/64d58efce2.js"
      crossorigin="anonymous"
    ></script>

    <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
