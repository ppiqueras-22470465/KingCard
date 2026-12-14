<?php
// No hace falta cambiar nada: en Docker usa sus variables de entorno y, si no existen
// (XAMPP), usa localhost / root / sin contraseña. Para otros datos, cambia los valores de después de ?:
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
