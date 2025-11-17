<?php
// Configuración de la conexión a la base de datos MySQLi.

define('DB_HOST', 'localhost');
define('DB_USER', 'user_web'); 
define('DB_PASS', 'Abc_1503*'); 
define('DB_NAME', 'users');

$conexion = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conexion->connect_error) {
    die("Fallo en la conexión a MySQL: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");

?>