<?php
// Importa un archivo SQL cargado por el administrador.
// Usa el archivo para crear la base de datos y ejecutar su contenido.
require_once __DIR__ . '/config.php';

function showAlertAndRedirect($message) {
    $escaped = addslashes($message);
    echo "<script>alert('{$escaped}');window.location = '../admin/database.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    showAlertAndRedirect('Solo se permiten solicitudes POST.');
}

if (!isset($_FILES['archivo_sql']) || $_FILES['archivo_sql']['error'] !== UPLOAD_ERR_OK) {
    showAlertAndRedirect('Error al cargar el archivo SQL.');
}

$nombre_archivo = $_FILES['archivo_sql']['name'];
if (pathinfo($nombre_archivo, PATHINFO_EXTENSION) !== 'sql') {
    showAlertAndRedirect('El archivo debe tener extensión .sql.');
}

$archivo_temporal = $_FILES['archivo_sql']['tmp_name'];
$sql = file_get_contents($archivo_temporal);
if ($sql === false) {
    showAlertAndRedirect('No se pudo leer el archivo SQL.');
}

try {
    $dsn = 'mysql:host=' . DB_HOST . ';charset=' . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    if (defined('PDO::MYSQL_ATTR_MULTI_STATEMENTS')) {
        $options[PDO::MYSQL_ATTR_MULTI_STATEMENTS] = true;
    }

    $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, $options);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET ' . DB_CHARSET . ' COLLATE ' . DB_CHARSET . '_general_ci');
    $pdo->exec('USE `' . DB_NAME . '`');
    $pdo->exec($sql);

    showAlertAndRedirect("Archivo SQL importado correctamente: $nombre_archivo");
} catch (PDOException $e) {
    showAlertAndRedirect('Error al ejecutar el archivo SQL: ' . $e->getMessage());
} catch (Exception $e) {
    showAlertAndRedirect('Error inesperado: ' . $e->getMessage());
}
?>
