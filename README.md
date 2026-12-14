# KingCard
Este repositorio es una actividad de la universidad de la asignatura "desarrollo web y aplicaciones", los datos usados en este proyecto han sido generados por IA.
- Alumno: Pablo Piqueras Moreno
- Versión de PHP: 8.3 (funciona con cualquier PHP 8)
- Base de datos: christmas (MariaDB 11.8 / MySQL)
- Archivo SQL: piqueras_christmas.sql (crea la base de datos, las tablas y los datos de ejemplo)
- Usuario de conexión a la BD: root
- Contraseña de conexión a la BD: (vacía)
- La conexión está en un único archivo: conexion.php

Ruta de acceso: http://localhost/christmas

Nota: además de los datos que pide el enunciado, el registro incluye un "nombre de usuario"
para que el login sea único (igual que el de los Reyes Magos).

Usuarios de prueba:
- melchor / reyes2026
- gaspar / reyes2026
- baltasar / reyes2026
- (niño con carta) aurora / aurora123
- (niño sin carta) pablo / pablo123

Nota: por seguridad, tras 3 intentos de login fallidos seguidos se bloquea el acceso durante 5 minutos.


## Cómo se comunican los archivos

> El diagrama Mermaid y la tabla de archivos de esta sección se han generado con IA.

```mermaid
flowchart TD
    index[index.php<br/>redirige] -- "header Location" --> login[login.php<br/>formulario de login]
    login <-- "enlace" --> registro[registro.php<br/>alta de niño/a]
    registro -- "password_hash() + INSERT" --> login

    login -- "password_verify()<br/>rol = nino" --> carta[carta.php<br/>crear / editar carta]
    login -- "password_verify()<br/>rol = rey" --> reyes[reyes.php<br/>ver todas las cartas]

    carta -- "eliminar cuenta<br/>(confirmación en 2 pasos)" --> login
    carta --> logout[logout.php<br/>session_destroy]
    reyes --> logout
    logout --> login

    subgraph Datos
        conexion[conexion.php<br/>$conexion = new mysqli]
        db[(MySQL: christmas<br/>usuarios · cartas)]
        conexion --> db
    end

    registro -. require .-> conexion
    login -. require .-> conexion
    carta -. require .-> conexion
    reyes -. require .-> conexion

    css[style/style.css] -. link .-> login & registro & carta & reyes
```

| Archivo           | Qué hace                                                                                      | Tablas que usa                                                    |
| ----------------- | --------------------------------------------------------------------------------------------- | ----------------------------------------------------------------- |
| `sesion.php`      | Seguridad común: cookie HttpOnly/SameSite, token anti-CSRF, lectura segura de campos, errores ocultos y campo de contraseña con ojito | —                          |
| `conexion.php`    | Único punto de conexión a la BD (host, usuario, contraseña, nombre de BD)                     | —                                                                 |
| `index.php`       | Punto de entrada: redirige a `login.php`                                                      | —                                                                 |
| `registro.php`    | Alta de niño/a; guarda la contraseña con `password_hash()`                                    | `usuarios` (INSERT)                                               |
| `login.php`       | Comprueba con `password_verify()`, guarda el usuario en `$_SESSION` y redirige según el `rol`. A los 3 fallos (contados en `$_SESSION`) bloquea 5 minutos | `usuarios` (SELECT) |
| `carta.php`       | Si el niño ya tiene carta, la carga para editarla (UPDATE); si no, la crea (INSERT). Permite eliminar la cuenta con confirmación | `cartas`, `usuarios` (DELETE)                          |
| `reyes.php`       | Solo para `rol = rey`: lista niños y cartas, sin la contraseña                                | `usuarios` LEFT JOIN `cartas` (salen también los niños sin carta) |
| `logout.php`      | Cierra la sesión y vuelve al login                                                            | —                                                                 |
| `style/style.css` | Estilos navideños comunes: cada página es una carta con borde de sobre y sello de lacre                                                 | —                                                                 |
| `img/belen-pie.svg` | Pie de página: los Reyes Magos camino del belén                                             | —                                                                 |
| `fonts/scriptina.woff` | Tipografía caligráfica Scriptina (Apostrophic Labs) para los títulos y el texto de la carta; el resto usa Lato (Google Fonts) | — |