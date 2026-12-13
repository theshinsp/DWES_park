<?php
require('../conexion.php');
/** @var PDO $db */
/*
He visto que la gente encadenaban los métodos
Fuente: https://es.stackoverflow.com/questions/81028/consultar-y-leer-datos-mysql-mediante-pdo-de-forma-segura-y-eficiente
*/
$dominios = $db->query("SELECT DISTINCT dominio FROM carta ORDER BY dominio ASC")->fetchAll(PDO::FETCH_COLUMN);
$tipos = $db->query("SELECT DISTINCT tipo FROM carta ORDER BY tipo ASC")->fetchAll(PDO::FETCH_COLUMN);

$busca = trim($_GET['busca'] ?? '');
$dominioSel = $_GET['dominio'] ?? '';
$tipoSel = $_GET['tipo'] ?? '';

// Voy añadiendo condiciones, así se pueden combinar y yo lo veo más sencillo
$sql = "SELECT id, nombre, dominio, tipo FROM carta WHERE 1=1";
$params = [];
if ($busca !== '') {
    $sql .= " AND nombre LIKE :busca";
    $params[':busca'] = '%' . $busca . '%';
}
if ($dominioSel !== '') {
    $sql .= " AND dominio = :dominio";
    $params[':dominio'] = $dominioSel;
}
if ($tipoSel !== '') {
    $sql .= " AND tipo = :tipo";
    $params[':tipo'] = $tipoSel;
}
$sql .= " ORDER BY nombre ASC";

try {
    $stmtBusca = $db->prepare($sql);
    $stmtBusca->execute($params);
    $cartas = $stmtBusca->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $cartas = [];
    echo "Error al cargar el catálogo: " . $e->getMessage();
}

?>
<h1>Riftbound</h1>

<hr>

<form method="get" style="margin-bottom: 10px;">
    <label for="busca">Nombre:</label>
    <input type="text" id="busca" name="busca" value="<?= $busca ?>">

    <label for="dominio">Dominio:</label>
    <select id="dominio" name="dominio">
        <option value="">Todos</option>
        <?php foreach ($dominios as $d): ?>
            <option value="<?= $d ?>" <?= ($dominioSel === $d) ? 'selected' : '' ?>><?= $d ?></option>
        <?php endforeach; ?>
    </select>

    <label for="tipo">Tipo:</label>
    <select id="tipo" name="tipo">
        <option value="">Todos</option>
        <?php foreach ($tipos as $t): ?>
            <option value="<?= $t ?>" <?= ($tipoSel === $t) ? 'selected' : '' ?>><?= $t ?></option>
        <?php endforeach; ?>
    </select>

    <input type="submit" value="Buscar">
</form>

<p><strong>Cartas encontradas:</strong> <?= count($cartas) ?></p>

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
            <tr>
                <td colspan="3">No se encontraron cartas.</td>
            </tr>
        <?php endif; ?>
    </table>

</div>
