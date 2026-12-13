<?php
session_start();
require 'conexion.php';

// Si ya hay sesión, a su página
if (isset($_SESSION['rol'])) {
    header('Location: ' . ($_SESSION['rol'] === 'rey' ? 'reyes.php' : 'carta.php'));
    exit;
}

$error = '';
$usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conexion->prepare('SELECT id, nombre, password, rol FROM usuarios WHERE usuario = ?');
    $stmt->bind_param('s', $usuario);
    $stmt->execute();
    $fila = $stmt->get_result()->fetch_assoc();

    if ($fila && password_verify($password, $fila['password'])) {
        session_regenerate_id(true);
        $_SESSION['id'] = $fila['id'];
        $_SESSION['nombre'] = $fila['nombre'];
        $_SESSION['rol'] = $fila['rol'];
        header('Location: ' . ($fila['rol'] === 'rey' ? 'reyes.php' : 'carta.php'));
        exit;
    }
    $error = 'Usuario o contraseña incorrectos.';
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar - Carta a los Reyes Magos</title>
    <link rel="stylesheet" href="style/style.css">
</head>

<body>
    <main>
        <h1>Carta a los Reyes Magos</h1>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <label for="usuario">Nombre de usuario</label>
            <input id="usuario" name="usuario" value="<?= htmlspecialchars($usuario) ?>" required autofocus>

            <label for="password">Contraseña</label>
            <input id="password" name="password" type="password" required>

            <button type="submit">Entrar</button>
        </form>

        <p><a href="registro.php">¿No tienes cuenta? Regístrate aquí</a></p>
    </main>
    <img class="pie" src="img/belen-pie.svg" alt="Los tres Reyes Magos montados en camello camino de Belén">
</body>

</html>