<?php
// Genera un respaldo SQL completo de la base de datos.
// El archivo de respaldo se guarda en la carpeta db/Respaldo.
require_once __DIR__ . '/config.php';

function showAlertAndRedirect($message) {
    $escaped = addslashes($message);
    echo "<script>alert('{$escaped}');window.location = '../admin/database.php';</script>";
    exit;
}

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec('SET NAMES ' . $pdo->quote(DB_CHARSET));

    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    $contenido = "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\r\nSET time_zone = \"+00:00\";\r\n\r\n\r\n/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;\r\n/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;\r\n/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;\r\n/*!40101 SET NAMES utf8 */;\r\n--\r\n-- Database: `" . DB_NAME . "`\r\n--\r\n\r\n\r\n";

    foreach ($tables as $tabla) {
        $tabla = trim($tabla);
        if ($tabla === '') {
            continue;
        }

        $createResult = $pdo->query('SHOW CREATE TABLE `' . $tabla . '`')->fetch(PDO::FETCH_ASSOC);
        if (isset($createResult['Create Table'])) {
            $contenido .= "\n\n" . $createResult['Create Table'] . ";\n\n";
        }

        $rows = $pdo->query('SELECT * FROM `' . $tabla . '`')->fetchAll(PDO::FETCH_NUM);
        $columnCount = count($rows) > 0 ? count($rows[0]) : 0;

        foreach ($rows as $index => $row) {
            if ($index % 100 === 0) {
                $contenido .= "\nINSERT INTO `{$tabla}` VALUES";
            }

            $values = [];
            for ($i = 0; $i < $columnCount; $i++) {
                if ($row[$i] === null) {
                    $values[] = 'NULL';
                } else {
                    $field = addslashes($row[$i]);
                    $field = str_replace("\n", "\\n", $field);
                    $values[] = '"' . $field . '"';
                }
            }

            $contenido .= '(' . implode(',', $values) . ')';
            $contenido .= ($index === count($rows) - 1) ? ";\n" : ",\n";
        }

        $contenido .= "\n\n\n";
    }

    $contenido .= "\r\n\r\n/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;\r\n/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;\r\n/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;";

    $carpeta = __DIR__ . '/Respaldo';
    if (!file_exists($carpeta)) {
        mkdir($carpeta, 0755, true);
    }

    date_default_timezone_set('America/La_Paz');
    $id = date('h.i.s A');
    $fecha = date('d-m-Y');
    $nombreDelArchivo = sprintf('%s/Respaldo_%s_%s.sql', $carpeta, $fecha, $id);

    if (file_put_contents($nombreDelArchivo, $contenido) === false) {
        throw new RuntimeException('No se pudo crear el archivo de respaldo.');
    }

    showAlertAndRedirect("Respaldo creado correctamente: $nombreDelArchivo");
} catch (PDOException $e) {
    showAlertAndRedirect('Error al crear el respaldo: ' . $e->getMessage());
} catch (Exception $e) {
    showAlertAndRedirect('Error inesperado: ' . $e->getMessage());
}
