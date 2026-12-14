<?php
require 'sesion.php';
require 'conexion.php';

// Solo pueden entrar niños con sesión; el resto (sin sesión o reyes) va al login
if (($_SESSION['rol'] ?? '') !== 'nino') {
    header('Location: login.php');
    exit;
}

$id = $_SESSION['id'];
// Un envío sin el token correcto (por ejemplo, desde otra web) no hace nada
$csrfMal = $_SERVER['REQUEST_METHOD'] === 'POST' && !csrfValido();
$accion = $_SERVER['REQUEST_METHOD'] === 'POST' && !$csrfMal ? (campo('accion') ?: 'guardar') : '';

// Paso 2 de la eliminación: ya ha confirmado, se borra la cuenta (su carta se borra sola por ON DELETE CASCADE)
if ($accion === 'eliminar') {
    $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id = ? AND rol = 'nino'");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    session_destroy();
    header('Location: login.php?eliminado=1');
    exit;
}

$campos = ['contenido', 'regalo1', 'regalo2', 'regalo3'];
$error = $csrfMal ? 'La página ha caducado, vuelve a intentarlo.' : '';
$mensaje = '';

// Carta ya guardada (null si todavía no ha escrito ninguna)
$stmt = $conexion->prepare('SELECT contenido, regalo1, regalo2, regalo3 FROM cartas WHERE usuario_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$guardada = $stmt->get_result()->fetch_assoc();
$carta = $guardada ?? array_fill_keys($campos, '');

if ($accion === 'guardar') {
    // strip_tags quita cualquier etiqueta HTML o <script> que intenten escribir
    foreach ($campos as $campo) {
        $carta[$campo] = strip_tags(campo($campo));
    }

    if (in_array('', $carta, true)) {
        $error = 'Escribe la carta y tus tres regalos.';
    } elseif (mb_strlen($carta['contenido']) > 5000) {
        $error = 'La carta es demasiado larga (máximo 5000 caracteres).';
    } elseif (max(array_map('mb_strlen', [$carta['regalo1'], $carta['regalo2'], $carta['regalo3']])) > 150) {
        $error = 'Cada regalo puede tener como máximo 150 caracteres.';
    } else {
        // Consulta preparada: los datos nunca se mezclan con el SQL (sin inyección).
        // Si el niño ya tenía carta, usuario_id es UNIQUE y se actualiza en vez de insertar.
        $stmt = $conexion->prepare(
            'INSERT INTO cartas (usuario_id, contenido, regalo1, regalo2, regalo3) VALUES (?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE contenido = VALUES(contenido), regalo1 = VALUES(regalo1),
                                     regalo2 = VALUES(regalo2), regalo3 = VALUES(regalo3)'
        );
        $stmt->bind_param('issss', $id, $carta['contenido'], $carta['regalo1'], $carta['regalo2'], $carta['regalo3']);
        $stmt->execute();
        $mensaje = $guardada ? '¡Carta actualizada! Los Reyes Magos ya tienen la nueva versión.' : '¡Tu carta ha llegado a los Reyes Magos!';
        $guardada = $carta;
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi carta - Carta a los Reyes Magos</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="icon" href="img/favicon.svg" type="image/svg+xml">
</head>

<body>
    <main class="ancho">
        <p class="salir"><a href="logout.php">Cerrar sesión</a></p>
        <h1>¡Hola, <?= htmlspecialchars($_SESSION['nombre']) ?>! Escribe tu carta</h1>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <?php if ($mensaje): ?>
            <p class="ok"><?= htmlspecialchars($mensaje) ?></p>
        <?php endif; ?>

        <form method="post">
            <?= campoCsrf() ?>
            <label for="contenido">Queridos Reyes Magos:</label>
            <textarea id="contenido" name="contenido" maxlength="5000" required><?= htmlspecialchars($carta['contenido']) ?></textarea>

            <div class="regalos">
                <div class="campo">
                    <label for="regalo1">🥇 1.º regalo</label>
                    <input id="regalo1" name="regalo1" maxlength="150" value="<?= htmlspecialchars($carta['regalo1']) ?>" required>
                </div>
                <div class="campo">
                    <label for="regalo2">🥈 2.º regalo</label>
                    <input id="regalo2" name="regalo2" maxlength="150" value="<?= htmlspecialchars($carta['regalo2']) ?>" required>
                </div>
                <div class="campo">
                    <label for="regalo3">🥉 3.º regalo</label>
                    <input id="regalo3" name="regalo3" maxlength="150" value="<?= htmlspecialchars($carta['regalo3']) ?>" required>
                </div>
            </div>

            <button type="submit"><?= $guardada ? 'Guardar cambios' : 'Enviar carta a los Reyes' ?></button>
        </form>

        <?php if ($accion === 'confirmar'): ?>
            <!-- Paso 1 hecho: se pide confirmación antes de borrar -->
            <form method="post" class="confirmar">
                <?= campoCsrf() ?>
                <p>¿Seguro que quieres eliminar tu cuenta? También se borrará tu carta y no se puede deshacer.</p>
                <button type="submit" name="accion" value="eliminar" class="peligro">Sí, eliminar mi cuenta</button>
                <a href="carta.php">No, cancelar</a>
            </form>
        <?php else: ?>
            <form method="post" class="zona-peligro">
                <?= campoCsrf() ?>
                <button type="submit" name="accion" value="confirmar" class="peligro">Eliminar mi cuenta</button>
            </form>
        <?php endif; ?>
    </main>

    <img class="pie" src="img/belen-pie.svg" alt="Los tres Reyes Magos montados en camello camino de Belén">
</body>

</html>
