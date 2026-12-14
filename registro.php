<?php
require 'sesion.php';
require 'conexion.php';

$error = '';
// Longitud máxima de cada campo, la misma que su columna en la base de datos
// (la edad no tiene: se comprueba con el rango 0-120)
$maximos = ['nombre' => 100, 'apellidos' => 150, 'edad' => null, 'direccion' => 255, 'usuario' => 50];
$datos = array_fill_keys(array_keys($maximos), '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($maximos as $nombre => $maximo) {
        // strip_tags: igual que en la carta, no se guarda HTML
        $datos[$nombre] = strip_tags(campo($nombre));
    }
    $password = $_POST['password'] ?? '';
    $password = is_string($password) ? $password : '';
    $edad = filter_var($datos['edad'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 120]]);
    $demasiadoLargo = array_filter($maximos, fn($maximo, $nombre) => $maximo !== null && mb_strlen($datos[$nombre]) > $maximo, ARRAY_FILTER_USE_BOTH);

    if (!csrfValido()) {
        $error = 'La página ha caducado, vuelve a intentarlo.';
    } elseif (in_array('', $datos, true) || trim($password) === '') {
        $error = 'Rellena todos los campos.';
    } elseif ($demasiadoLargo) {
        $error = 'El campo "' . array_key_first($demasiadoLargo) . '" es demasiado largo.';
    } elseif ($edad === false) {
        $error = 'La edad debe ser un número entero entre 0 y 120.';
    } elseif (preg_match('/\s/', $datos['usuario'])) {
        $error = 'El nombre de usuario no puede tener espacios.';
    } elseif (strlen($password) < 8 || strlen($password) > 72
        || !preg_match('/[a-z]/', $password) || !preg_match('/[A-Z]/', $password)
        || !preg_match('/[0-9]/', $password) || !preg_match('/[^a-zA-Z0-9]/', $password)
        || preg_match('/\s/', $password)) {
        $error = 'La contraseña debe tener entre 8 y 72 caracteres, sin espacios, con mayúscula, minúscula, número y símbolo.';
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        $stmt = $conexion->prepare(
            "INSERT INTO usuarios (usuario, password, nombre, apellidos, edad, direccion, rol)
             VALUES (?, ?, ?, ?, ?, ?, 'nino')"
        );
        $stmt->bind_param('ssssis', $datos['usuario'], $hash, $datos['nombre'], $datos['apellidos'], $edad, $datos['direccion']);
        try {
            $stmt->execute();
            header('Location: login.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() !== 1062) {
                throw $e;
            }
            $error = 'Ese nombre de usuario ya existe, elige otro.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Carta a los Reyes Magos</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="icon" href="img/favicon.svg" type="image/svg+xml">
</head>

<body>
    <main class="ancho">
        <h1>Regístrate para escribir tu carta</h1>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post" class="dos-columnas">
            <?= campoCsrf() ?>
            <div class="campo">
                <label for="nombre">Nombre</label>
                <input id="nombre" name="nombre" maxlength="100" value="<?= htmlspecialchars($datos['nombre']) ?>" required>
            </div>

            <div class="campo">
                <label for="apellidos">Apellidos</label>
                <input id="apellidos" name="apellidos" maxlength="150" value="<?= htmlspecialchars($datos['apellidos']) ?>" required>
            </div>

            <div class="campo">
                <label for="edad">Edad</label>
                <input id="edad" name="edad" type="number" min="0" max="120" value="<?= htmlspecialchars($datos['edad']) ?>" required>
            </div>

            <div class="campo">
                <label for="direccion">Dirección</label>
                <input id="direccion" name="direccion" maxlength="255" value="<?= htmlspecialchars($datos['direccion']) ?>" required>
            </div>

            <div class="campo">
                <label for="usuario">Nombre de usuario</label>
                <input id="usuario" name="usuario" maxlength="50" pattern="\S+" title="Sin espacios" value="<?= htmlspecialchars($datos['usuario']) ?>" required>
            </div>

            <div class="campo">
                <label for="password">Contraseña</label>
                <?= campoPassword('minlength="8" maxlength="72" aria-describedby="ayuda-password"') ?>
            </div>

            <p id="ayuda-password" class="ayuda">La contraseña necesita 8 caracteres o más, sin espacios, con mayúscula, minúscula, número y símbolo.</p>

            <button type="submit">Registrarme</button>
        </form>

        <p><a href="login.php">¿Ya tienes cuenta? Entra aquí</a></p>
    </main>

    <img class="pie" src="img/belen-pie.svg" alt="Los tres Reyes Magos montados en camello camino de Belén">
</body>

</html>