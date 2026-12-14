<?php
require 'sesion.php';
require 'conexion.php';

const MAX_INTENTOS = 3;
const MINUTOS_BLOQUEO = 5;
// Hash de una contraseña aleatoria: si el usuario no existe se comprueba contra este,
// así el login tarda lo mismo y no delata qué usuarios existen
const HASH_FALSO = '$2y$12$QgrxTc9q.uZnYgGcoBzR6OAPZfYqoSZjzWN7I82JWu4e0hykGtMDG';

$error = '';
$usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = campo('usuario');
    $password = $_POST['password'] ?? '';
    $ip = $_SERVER['REMOTE_ADDR'];

    // ¿Esta conexión está bloqueada por demasiados fallos?
    $stmt = $conexion->prepare('SELECT CEIL(TIMESTAMPDIFF(SECOND, NOW(), bloqueado_hasta) / 60) FROM intentos_login WHERE ip = ? AND bloqueado_hasta > NOW()');
    $stmt->bind_param('s', $ip);
    $stmt->execute();
    $minutosRestantes = $stmt->get_result()->fetch_row()[0] ?? null;

    if (!csrfValido()) {
        $error = 'La página ha caducado, vuelve a intentarlo.';
    } elseif ($minutosRestantes !== null) {
        $error = "Demasiados intentos fallidos. Espera $minutosRestantes minuto(s) y vuelve a probar.";
    } else {
        $stmt = $conexion->prepare('SELECT id, nombre, password, rol FROM usuarios WHERE usuario = ?');
        $stmt->bind_param('s', $usuario);
        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();

        // Se comprueba siempre (también con HASH_FALSO) para que el tiempo de respuesta sea el mismo
        $correcta = password_verify(is_string($password) ? $password : '', $fila['password'] ?? HASH_FALSO);

        if ($fila && $correcta) {
            $stmt = $conexion->prepare('DELETE FROM intentos_login WHERE ip = ?');
            $stmt->bind_param('s', $ip);
            $stmt->execute();

            session_regenerate_id(true);
            $_SESSION['id'] = $fila['id'];
            $_SESSION['nombre'] = $fila['nombre'];
            $_SESSION['rol'] = $fila['rol'];
        } else {
            // Suma un fallo; al llegar a MAX_INTENTOS se bloquea la IP unos minutos y el contador vuelve a 0
            $stmt = $conexion->prepare('INSERT INTO intentos_login (ip, fallos) VALUES (?, 1) ON DUPLICATE KEY UPDATE fallos = fallos + 1');
            $stmt->bind_param('s', $ip);
            $stmt->execute();
            $stmt = $conexion->prepare('UPDATE intentos_login SET fallos = 0, bloqueado_hasta = NOW() + INTERVAL ? MINUTE WHERE ip = ? AND fallos >= ?');
            $minutos = MINUTOS_BLOQUEO;
            $max = MAX_INTENTOS;
            $stmt->bind_param('isi', $minutos, $ip, $max);
            $stmt->execute();

            $error = $stmt->affected_rows
                ? 'Demasiados intentos fallidos. Espera ' . MINUTOS_BLOQUEO . ' minutos y vuelve a probar.'
                : 'Usuario o contraseña incorrectos.';
        }
    }
}

// Con sesión (recién iniciada o de antes), cada uno a su página
if (isset($_SESSION['rol'])) {
    header('Location: ' . ($_SESSION['rol'] === 'rey' ? 'reyes.php' : 'carta.php'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar - Carta a los Reyes Magos</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="icon" href="img/favicon.svg" type="image/svg+xml">
</head>

<body>
    <main>
        <h1>Carta a los Reyes Magos</h1>

        <?php if (isset($_GET['eliminado'])): ?>
            <p class="ok">Tu cuenta se ha eliminado. ¡Hasta pronto!</p>
        <?php endif; ?>
        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <?= campoCsrf() ?>
            <label for="usuario">Nombre de usuario</label>
            <input id="usuario" name="usuario" value="<?= htmlspecialchars($usuario) ?>" required autofocus>

            <label for="password">Contraseña</label>
            <?= campoPassword() ?>

            <button type="submit">Entrar</button>
        </form>

        <p><a href="registro.php">¿No tienes cuenta? Regístrate aquí</a></p>
    </main>
    <img class="pie" src="img/belen-pie.svg" alt="Los tres Reyes Magos montados en camello camino de Belén">
</body>

</html>