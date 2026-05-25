<?php
// Borra la base de datos completa definida en config.php.
// Esta acción es para uso administrativo y debe usarse con cuidado.
require_once __DIR__ . '/config.php';

function showAlertAndRedirect($message) {
    $escaped = addslashes($message);
    echo "<script>alert('{$escaped}');window.location = '../admin/database.php';</script>";
    exit;
}

try {
    $dsn = 'mysql:host=' . DB_HOST . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec('DROP DATABASE IF EXISTS `' . DB_NAME . '`');
    showAlertAndRedirect("Base de datos " . DB_NAME . " borrada correctamente.");
} catch (PDOException $e) {
    showAlertAndRedirect('Error al borrar la base de datos: ' . $e->getMessage());
} catch (Exception $e) {
    showAlertAndRedirect('Error inesperado: ' . $e->getMessage());
}
?>
