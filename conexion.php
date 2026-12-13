<?php
// Variables de entorno de Docker se tiene que cambiar por las que tengas en tu ordenador.
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASSWORD') ?: '';

$conexion = new mysqli($host, $user, $pass, 'christmas');
if ($conexion->connect_error) {
    die('Error de conexión: ' . $conexion->connect_error);
}
$conexion->set_charset('utf8mb4');
