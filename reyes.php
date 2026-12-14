<?php
require 'sesion.php';
require 'conexion.php';

// Solo pueden entrar los Reyes Magos; el resto va al login
if (($_SESSION['rol'] ?? '') !== 'rey') {
    header('Location: login.php');
    exit;
}

// Todos los niños con su carta (LEFT JOIN: también salen los que aún no la han escrito).
// Se piden las columnas una a una para no traer nunca la contraseña.
$ninos = $conexion->query(
    "SELECT u.nombre, u.apellidos, u.edad, u.direccion, u.usuario,
            c.contenido, c.regalo1, c.regalo2, c.regalo3
     FROM usuarios u
     LEFT JOIN cartas c ON c.usuario_id = u.id
     WHERE u.rol = 'nino'
     ORDER BY u.nombre, u.apellidos"
)->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de los Reyes Magos</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="icon" href="img/favicon.svg" type="image/svg+xml">
</head>

<body>
    <main class="ancho">
        <p class="salir"><a href="logout.php">Cerrar sesión</a></p>
        <h1>Majestad <?= htmlspecialchars($_SESSION['nombre']) ?>, estas son las cartas</h1>
        <p><?= count($ninos) ?> niños y niñas registrados. Pulsa en un nombre para leer su carta.</p>

        <?php if (!$ninos): ?>
            <p class="error">Todavía no se ha registrado ningún niño.</p>
        <?php endif; ?>

        <?php foreach ($ninos as $nino): ?>
            <details class="nino">
                <summary>
                    <span><?= htmlspecialchars($nino['nombre'] . ' ' . $nino['apellidos']) ?></span>
                    <?php if ($nino['contenido'] !== null): ?>
                        <span class="estado enviada">✉️ Carta enviada</span>
                    <?php else: ?>
                        <span class="estado">Sin carta</span>
                    <?php endif; ?>
                </summary>

                <dl class="datos">
                    <dt>Edad</dt>
                    <dd><?= htmlspecialchars($nino['edad']) ?> años</dd>
                    <dt>Dirección</dt>
                    <dd><?= htmlspecialchars($nino['direccion']) ?></dd>
                    <dt>Usuario</dt>
                    <dd><?= htmlspecialchars($nino['usuario']) ?></dd>
                </dl>

                <?php if ($nino['contenido'] !== null): ?>
                    <h2>Su carta</h2>
                    <p class="texto-carta"><?= nl2br(htmlspecialchars($nino['contenido'])) ?></p>

                    <h2>Regalos por orden de preferencia</h2>
                    <ol class="lista-regalos">
                        <li><?= htmlspecialchars($nino['regalo1']) ?></li>
                        <li><?= htmlspecialchars($nino['regalo2']) ?></li>
                        <li><?= htmlspecialchars($nino['regalo3']) ?></li>
                    </ol>
                <?php else: ?>
                    <p class="texto-carta">Todavía no ha escrito su carta.</p>
                <?php endif; ?>
            </details>
        <?php endforeach; ?>
    </main>

    <img class="pie" src="img/belen-pie.svg" alt="Los tres Reyes Magos montados en camello camino de Belén">
</body>

</html>
