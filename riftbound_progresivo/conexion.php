<?php
// Conexión con PDO (importa antes coleccion_riftbound.sql)
$db = new PDO("mysql:host=localhost;dbname=coleccion_riftbound;charset=utf8mb4", "root", "");
// Los errores de SQL lanzan PDOException, así funcionan los try/catch
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
