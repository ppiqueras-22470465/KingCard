CARTA A LOS REYES MAGOS (KingCard)
==================================

Alumno: Pablo Piqueras Moreno
Versión de PHP: 8.3 (funciona con cualquier PHP 8)
Base de datos: christmas (MariaDB 11.8 / MySQL)
Archivo SQL: piqueras_christmas.sql (crea la base de datos, las tablas y los datos de ejemplo)
Usuario de conexión a la BD: root
Contraseña de conexión a la BD: (vacía)
La conexión está en un único archivo: conexion.php

Ruta de acceso al proyecto: http://localhost/christmas

INSTALACIÓN
-----------
1. Importar piqueras_christmas.sql en phpMyAdmin (o con: mysql -u root < piqueras_christmas.sql).
2. Descomprimir piqueras.zip dentro de htdocs (queda la carpeta htdocs/christmas).
3. Abrir http://localhost/christmas

USUARIOS DE PRUEBA
------------------
- melchor / reyes2026   (Rey Mago)
- gaspar / reyes2026    (Rey Mago)
- baltasar / reyes2026  (Rey Mago)
- aurora / aurora123    (niña con carta enviada: para probar la edición)
- pablo / pablo123      (niño sin carta: para probar el estado vacío)

NOTAS
-----
- Además de los datos que pide el enunciado, el registro incluye un "nombre de usuario"
  para que el login sea único (igual que el de los Reyes Magos).
- Por seguridad, tras 3 intentos de login fallidos seguidos se bloquea el acceso durante 5 minutos.
- Las contraseñas nuevas deben tener 8 caracteres o más, con mayúscula, minúscula, número y símbolo.
- Tipografías: Scriptina (Apostrophic Labs, incluida en fonts/) para la carta y Lato (Google Fonts) para los campos.
- Los datos de ejemplo de este proyecto se han generado con IA.
- El archivo README.md incluye un diagrama Mermaid de cómo se comunican los archivos
  (se ve dibujado en GitHub o en la vista previa de VS Code). El diagrama y su tabla
  de archivos también se han generado con IA.
