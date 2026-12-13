<?php
session_start(); // abrimos la sesión (siempre antes de cualquier salida HTML)
require('../conexion.php');
/** @var PDO $db */

$mensaje = '';
$errores = [];

// Esta parte es la que pide en el 4
if (isset($_POST['entrar'])) {
    $jugador = trim($_POST['jugador'] ?? '');
    $nombreColeccion = trim($_POST['coleccion'] ?? '');
    if ($jugador === '' || $nombreColeccion === '') {
        $errores[] = 'Debes indicar el nombre del jugador y de la colección.';
    } else {
        $_SESSION['jugador'] = $jugador;
        $_SESSION['coleccion'] = $nombreColeccion;
    }
}
if (isset($_POST['salir'])) {
    // Solo se destruye la sesión. La cookie del tema es otra cosa y no se debería tocar, en principio.
    session_destroy();
    header('Location: ejercicio4.php');
    exit;
}
$identificado = isset($_SESSION['jugador']);

// Lo del ejercicio 3.
$ficha = null;
if (isset($_GET['id'])) {
    try {
        $stmtFicha = $db->prepare("SELECT id, nombre, dominio, tipo FROM carta WHERE id = ?");
        $stmtFicha->execute([$_GET['id']]);
        $ficha = $stmtFicha->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Error al cargar la ficha: " . $e->getMessage();
    }
}

// Lo del ejercicio 2.
$dominios = $db->query("SELECT DISTINCT dominio FROM carta ORDER BY dominio ASC")->fetchAll(PDO::FETCH_COLUMN);
$tipos = $db->query("SELECT DISTINCT tipo FROM carta ORDER BY tipo ASC")->fetchAll(PDO::FETCH_COLUMN);

$busca = trim($_GET['busca'] ?? '');
$dominioSel = $_GET['dominio'] ?? '';
$tipoSel = $_GET['tipo'] ?? '';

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

$filtros = http_build_query(['busca' => $busca, 'dominio' => $dominioSel, 'tipo' => $tipoSel]);

?>
<h1>Riftbound</h1>

<?php if ($identificado): ?>
    <p>
        Jugador: <strong><?= $_SESSION['jugador'] ?></strong> ·
        Colección: <strong><?= $_SESSION['coleccion'] ?></strong>
    </p>
    <form method="post">
        <input type="submit" name="salir" value="Cerrar sesión">
    </form>
<?php else: ?>
    <form method="post">
        <label for="jugador">Jugador:</label>
        <input type="text" id="jugador" name="jugador">
        <label for="coleccion">Colección:</label>
        <input type="text" id="coleccion" name="coleccion">
        <input type="submit" name="entrar" value="Entrar">
    </form>
<?php endif; ?>

<?php foreach ($errores as $error): ?>
    <p style="color: red;"><?= $error ?></p>
<?php endforeach; ?>
<?php if ($mensaje !== ''): ?>
    <p style="color: green;"><strong><?= $mensaje ?></strong></p>
<?php endif; ?>
<hr>

<?php if ($ficha): ?>
    <div style="border: 1px solid gray; padding: 10px; margin-bottom: 10px;">
        <strong>Nº:</strong> <?= $ficha['id'] ?><br>
        <strong>Nombre:</strong> <?= $ficha['nombre'] ?><br>
        <strong>Dominio:</strong> <?= $ficha['dominio'] ?><br>
        <strong>Tipo:</strong> <?= $ficha['tipo'] ?>
    </div>
<?php elseif (isset($_GET['id'])): ?>
    <p>No existe la carta solicitada.</p>
<?php endif; ?>

<!-- Formulario con buscador por nombre y filtros por dominio y tipo -->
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
                    <td><a href="?id=<?= $carta['id'] ?>&<?= $filtros ?>"><?= $carta['nombre'] ?></a></td>
                    <td><?= $carta['dominio'] ?></td>
                    <td><?= $carta['tipo'] ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="3">No se encontraron cartas.</td></tr>
        <?php endif; ?>
    </table>

</div>
