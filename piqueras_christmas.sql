CREATE DATABASE IF NOT EXISTS christmas;

USE christmas; 

DROP TABLE IF EXISTS intentos_login;
DROP TABLE IF EXISTS cartas;
DROP TABLE IF EXISTS usuarios;


CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(150) NULL,
    edad INT NULL,
    direccion VARCHAR(255) NULL,
    rol ENUM('nino', 'rey') NOT NULL DEFAULT 'nino'
);

-- Intentos de login fallidos por IP: a los 3 fallos se bloquea unos minutos
CREATE TABLE intentos_login (
    ip VARCHAR(45) PRIMARY KEY,
    fallos INT NOT NULL DEFAULT 0,
    bloqueado_hasta DATETIME NULL
);

CREATE TABLE cartas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL UNIQUE,
    contenido TEXT NOT NULL,
    regalo1 VARCHAR(150) NOT NULL,
    regalo2 VARCHAR(150) NOT NULL,
    regalo3 VARCHAR(150) NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Reyes Magos (contraseña: reyes2026)
INSERT INTO usuarios (usuario, password, nombre, rol) VALUES
('melchor',  '$2y$12$ZRErU0sFikDtFCpLizlWAOq3puV86G3FyAukJ7xaDiXA0JlRYDgiq', 'Melchor',  'rey'),
('gaspar',   '$2y$12$ZRErU0sFikDtFCpLizlWAOq3puV86G3FyAukJ7xaDiXA0JlRYDgiq', 'Gaspar',   'rey'),
('baltasar', '$2y$12$ZRErU0sFikDtFCpLizlWAOq3puV86G3FyAukJ7xaDiXA0JlRYDgiq', 'Baltasar', 'rey');

-- Niños de ejemplo (aurora / aurora123 con carta, pablo / pablo123 sin carta)
INSERT INTO usuarios (usuario, password, nombre, apellidos, edad, direccion, rol) VALUES
('aurora', '$2y$12$0znDSQwHuB2hW2wBnBEpSuupVQt/PAMUk.l5xcR6yrU0N.PuLcmZG', 'Aurora', 'Corbellini', 7, 'C/ Mayor 1, Madrid', 'nino'),
('pablo', '$2y$12$UaYuy.Xje1uP5aiG7wSMhOmwDH6x7DGRxiKMOvJjAK78pj1P0mKA6', 'Pablo', 'Piqueras', 9, 'Av. de la Paz 23, Sevilla', 'nino');

INSERT INTO cartas (usuario_id, contenido, regalo1, regalo2, regalo3) VALUES
((SELECT id FROM usuarios WHERE usuario = 'aurora'),
 'Queridos Reyes Magos: este año me he portado muy bien, he ayudado en casa y he sacado buenas notas. ¡Muchas gracias!',
 'Bicicleta', 'Libro de dinosaurios', 'Juego de pintura');
