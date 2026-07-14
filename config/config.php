<?php
/**
 * Configuración inicial del proyecto Sistema Académico
 * Datos de conexión a la base de datos.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'sistema_academico');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $conexion = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
        DB_USER,
        DB_PASS
    );
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
