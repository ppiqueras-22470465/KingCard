<?php
// Variables de entorno de Docker se tiene que cambiar por las que tengas en tu ordenador.
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASSWORD') ?: '';

try {
    $conexion = new mysqli($host, $user, $pass, 'christmas');
} catch (mysqli_sql_exception $e) {
    // Mensaje genérico: el detalle del error (host, usuario) no se enseña al visitante
    die('No se puede conectar con la base de datos. Revisa los datos de conexion.php.');
}
$conexion->set_charset('utf8mb4');
