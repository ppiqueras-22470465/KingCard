<?php
require 'conexion.php';

$error = '';
$campos = ['nombre', 'apellidos', 'edad', 'direccion', 'usuario'];
$datos = array_fill_keys($campos, '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($campos as $campo) {
        $datos[$campo] = trim($_POST[$campo] ?? '');
    }
    $password = $_POST['password'] ?? '';
    $edad = filter_var($datos['edad'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

    if (in_array('', $datos, true) || $password === '') {
        $error = 'Rellena todos los campos.';
    } elseif ($edad === false) {
        $error = 'La edad debe ser un número entero.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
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
            <div class="campo">
                <label for="nombre">Nombre</label>
                <input id="nombre" name="nombre" value="<?= htmlspecialchars($datos['nombre']) ?>" required>
            </div>

            <div class="campo">
                <label for="apellidos">Apellidos</label>
                <input id="apellidos" name="apellidos" value="<?= htmlspecialchars($datos['apellidos']) ?>" required>
            </div>

            <div class="campo">
                <label for="edad">Edad</label>
                <input id="edad" name="edad" type="number" min="0" value="<?= htmlspecialchars($datos['edad']) ?>" required>
            </div>

            <div class="campo">
                <label for="direccion">Dirección</label>
                <input id="direccion" name="direccion" value="<?= htmlspecialchars($datos['direccion']) ?>" required>
            </div>

            <div class="campo">
                <label for="usuario">Nombre de usuario</label>
                <input id="usuario" name="usuario" value="<?= htmlspecialchars($datos['usuario']) ?>" required>
            </div>

            <div class="campo">
                <label for="password">Contraseña</label>
                <input id="password" name="password" type="password" required>
            </div>

            <button type="submit">Registrarme</button>
        </form>

        <p><a href="login.php">¿Ya tienes cuenta? Entra aquí</a></p>
    </main>

    <img class="pie" src="img/belen-pie.svg" alt="Los tres Reyes Magos montados en camello camino de Belén">
</body>

</html>