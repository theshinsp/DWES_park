-- Riftbound: base de datos para los ejercicios de sesiones, cookies y PDO.
-- MySQL / MariaDB. Importar este archivo antes de empezar.
-- Nombres del catálogo en inglés; categorías traducidas cuando procede.
-- Fuente del catálogo: https://playriftbound.com/en-us/card-gallery/
-- Los registros de gestión son ejemplos ficticios para la actividad.
-- Reimportar conserva los cambios de las tablas existentes.
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS coleccion_riftbound CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE coleccion_riftbound;

CREATE TABLE IF NOT EXISTS carta (
    id INT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    dominio VARCHAR(30) NOT NULL,
    tipo VARCHAR(30) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS coleccion (
    id INT PRIMARY KEY AUTO_INCREMENT,
    carta_id INT NOT NULL UNIQUE,
    nota VARCHAR(60) NOT NULL,
    cantidad INT NOT NULL,
    CHECK (cantidad BETWEEN 1 AND 99),
    FOREIGN KEY (carta_id) REFERENCES carta(id)
) ENGINE=InnoDB;

START TRANSACTION;
INSERT INTO carta (id, nombre, dominio, tipo) VALUES
(1, 'Blazing Scorcher', 'Fury', 'Unidad'),
(2, 'Cleave', 'Fury', 'Hechizo'),
(3, 'Iron Ballista', 'Fury', 'Equipo'),
(4, 'Brazen Buccaneer', 'Fury', 'Unidad'),
(5, 'Clockwork Keeper', 'Calm', 'Unidad'),
(6, 'Charm', 'Calm', 'Hechizo'),
(7, 'Mask of Foresight', 'Calm', 'Equipo'),
(8, 'Defy', 'Calm', 'Hechizo'),
(9, 'Eager Apprentice', 'Mind', 'Unidad'),
(10, 'Consult the Past', 'Mind', 'Hechizo'),
(11, 'Orb of Regret', 'Mind', 'Equipo'),
(12, 'Falling Comet', 'Mind', 'Hechizo'),
(13, 'Bilgewater Bully', 'Body', 'Unidad'),
(14, 'Cannon Barrage', 'Body', 'Hechizo'),
(15, 'Arena Bar', 'Body', 'Equipo'),
(16, 'Challenge', 'Body', 'Hechizo'),
(17, 'Cemetery Attendant', 'Chaos', 'Unidad'),
(18, 'Fight or Flight', 'Chaos', 'Hechizo'),
(19, 'Pack of Wonders', 'Chaos', 'Equipo'),
(20, 'Ember Monk', 'Chaos', 'Unidad'),
(21, 'Cruel Patron', 'Order', 'Unidad'),
(22, 'Back to Back', 'Order', 'Hechizo'),
(23, 'Forge of the Future', 'Order', 'Equipo'),
(24, 'Call to Glory', 'Order', 'Hechizo')
ON DUPLICATE KEY UPDATE id = carta.id;

INSERT INTO coleccion (id, carta_id, nota, cantidad) VALUES
(1, 1, 'Para intercambios', 3),
(2, 2, 'Colección principal', 2)
ON DUPLICATE KEY UPDATE id = coleccion.id;
COMMIT;
