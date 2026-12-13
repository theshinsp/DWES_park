<?php
require('../conexion.php');
/** @var PDO $db */
$consultaCartas = $db->query("SELECT id, nombre, dominio, tipo FROM carta ORDER BY nombre ASC");
$cartas = $consultaCartas->fetchAll(PDO::FETCH_ASSOC);

/* Abajo usaré colspan para que el mensaje se vea en una celda si no se encuentran cartas*/
?>
<h1>Riftbound</h1>

<hr>

<div style="display: flex; justify-content: space-evenly; align-items: flex-start;">
    <table border="1" cellpadding="6">
        <caption>CATÁLOGO</caption>
        <tr>
            <th>Nombre</th>
            <th>Dominio</th>
            <th>Tipo</th>
        </tr>
        <?php if (count($cartas) > 0): ?>
            <?php foreach ($cartas as $carta): ?>
                <tr>
                    <td><?= $carta['nombre'] ?></td>
                    <td><?= $carta['dominio'] ?></td>
                    <td><?= $carta['tipo'] ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="3">No se encontraron cartas.</td></tr>
        <?php endif; ?>
    </table>

</div>
