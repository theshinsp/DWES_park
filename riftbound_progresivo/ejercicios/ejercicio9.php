<?php
// VOY A DEJAR TODAS LOS COMENTARIOS DE EJERCICIOS ANTERIORES, YA QUE ESTE FICHERO ES EL FINAL.
session_start(); // abrimos la sesión (siempre antes de cualquier salida HTML)
require('../conexion.php');
/** @var PDO $db */

$mensaje = '';
$errores = [];
// Validación común para añadir (ej6) y editar (ej8). Devuelve la lista de errores.
function validar($nota, $cantidad)
{
    $errores = [];
    // mb_strlen cuenta caracteres (strlen cuenta bytes: una "ñ" ocuparía 2)
    if (mb_strlen($nota) > 60) {
        $errores[] = 'La nota no puede tener más de 60 caracteres.';
    }
    // filter_var comprueba a la vez que es un entero y que está entre 1 y 99
    if (filter_var($cantidad, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 99]]) === false) {
        $errores[] = 'La cantidad debe ser un número entero entre 1 y 99.';
    }
    return $errores;
}

// Ej5
const TEMAS = ['claro', 'oscuro'];
const DURACION_TEMA = 30 * 24 * 60 * 60;

// Las cookies se envían antes de cualquier salida HTML y luego redirigimos
// para que la nueva cookie ya esté disponible en $_COOKIE.
if (isset($_POST['guardar_tema'])) {
    $nuevoTema = $_POST['tema'] ?? '';
    if (in_array($nuevoTema, TEMAS, true)) {
        setcookie('tema', $nuevoTema, time() + DURACION_TEMA, '/');
    }
    header('Location: ejercicio9.php?' . $_SERVER['QUERY_STRING']);
    exit;
}
if (isset($_POST['borrar_tema'])) {
    // Para borrar una cookie se le pone una fecha de expiración pasada
    setcookie('tema', '', time() - 3600, '/');
    header('Location: ejercicio9.php?' . $_SERVER['QUERY_STRING']);
    exit;
}

$tema = $_COOKIE['tema'] ?? 'claro';
if (!in_array($tema, TEMAS, true)) {
    $tema = 'claro';
}
if ($tema === 'oscuro') {
    $fondo = '#1e1e1e';
    $letras = '#f0f0f0';
    $enlaces = '#8ab4f8';
} else {
    $fondo = 'white';
    $letras = 'black';
    $enlaces = '#0645ad';
}

// Ej4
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
    // Solo se destruye la sesión. La cookie del tema es otra cosa y no se toca.
    session_destroy();
    header('Location: ejercicio9.php');
    exit;
}
$identificado = isset($_SESSION['jugador']);

// Ej3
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

// Ej6
$yaEnColeccion = false;
if ($ficha) {
    $stmtYa = $db->prepare("SELECT id FROM coleccion WHERE carta_id = ?");
    $stmtYa->execute([$ficha['id']]);
    $yaEnColeccion = $stmtYa->fetch() !== false;
}
// Solo se añade si hay sesión activa
if (isset($_POST['anadir']) && $identificado && $ficha) {
    $nota = trim($_POST['nota'] ?? '');
    $cantidad = $_POST['cantidad'] ?? '';
    $errores = validar($nota, $cantidad);
    if ($yaEnColeccion) {
        $errores[] = 'Esta carta ya está registrada en la colección.';
    }
    if (empty($errores)) {
        try {
            $consultaAnadir = $db->prepare("INSERT INTO coleccion (carta_id, nota, cantidad) VALUES (?, ?, ?)");
            $consultaAnadir->execute([$ficha['id'], $nota, $cantidad]);
            $mensaje = $ficha['nombre'] . ' añadida a la colección.';
            $yaEnColeccion = true;
        } catch (PDOException $e) {
            $errores[] = 'Error al añadir: ' . $e->getMessage();
        }
    }
}

// Ej8
$editar = null;
if (isset($_GET['editar']) && $identificado) {
    $stmtEditar = $db->prepare("SELECT co.id, ca.nombre, co.nota, co.cantidad
                                FROM coleccion co JOIN carta ca ON co.carta_id = ca.id
                                WHERE co.id = ?");
    $stmtEditar->execute([$_GET['editar']]);
    $editar = $stmtEditar->fetch(PDO::FETCH_ASSOC);
}
if (isset($_POST['guardar']) && $editar) {
    $nota = trim($_POST['nota'] ?? '');
    $cantidad = $_POST['cantidad'] ?? '';
    $errores = validar($nota, $cantidad);
    if (empty($errores)) {
        $consultaEditar = $db->prepare("UPDATE coleccion SET nota = ?, cantidad = ? WHERE id = ?");
        $consultaEditar->execute([$nota, $cantidad, $editar['id']]);
        $mensaje = $editar['nombre'] . ' actualizada.';
        $editar = null; // ya no hace falta mostrar el formulario
    } else {
        // Volvemos a mostrar el formulario con lo que escribió el usuario
        $editar['nota'] = $nota;
        $editar['cantidad'] = $cantidad;
    }
}

// Lo que se piden en este ejercicio 9.
$retirar = null;
if (isset($_GET['retirar']) && $identificado) {
    $stmtRetirar = $db->prepare("SELECT co.id, ca.nombre, co.cantidad
                                 FROM coleccion co JOIN carta ca ON co.carta_id = ca.id
                                 WHERE co.id = ?");
    $stmtRetirar->execute([$_GET['retirar']]);
    $retirar = $stmtRetirar->fetch(PDO::FETCH_ASSOC);
}
// Solo se borra cuando llega el POST de confirmación.
// Se borra de "coleccion"; la fila de "carta" no se toca, sigue en el catálogo.
if (isset($_POST['confirmar']) && $retirar) {
    $consultaRetirar = $db->prepare("DELETE FROM coleccion WHERE id = ?");
    $consultaRetirar->execute([$retirar['id']]);
    $mensaje = $retirar['nombre'] . ' retirada de la colección.';
    $retirar = null;
}

// Ej2
$dominios = $db->query("SELECT DISTINCT dominio FROM carta ORDER BY dominio ASC")->fetchAll(PDO::FETCH_COLUMN);
$tipos = $db->query("SELECT DISTINCT tipo FROM carta ORDER BY tipo ASC")->fetchAll(PDO::FETCH_COLUMN);

$busca = trim($_GET['busca'] ?? '');
$dominioSel = $_GET['dominio'] ?? '';
$tipoSel = $_GET['tipo'] ?? '';

// Vamos añadiendo condiciones, así se pueden combinar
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

// Para conservar los filtros al entrar en una ficha (http_build_query codifica los valores)
$filtros = http_build_query(['busca' => $busca, 'dominio' => $dominioSel, 'tipo' => $tipoSel]);

// Ej7
$miColeccion = [];
if ($identificado) {
    $consultaColeccion = $db->query("SELECT co.id, ca.nombre, ca.dominio, ca.tipo, co.nota, co.cantidad
                                     FROM coleccion co JOIN carta ca ON co.carta_id = ca.id
                                     ORDER BY ca.nombre ASC");
    $miColeccion = $consultaColeccion->fetchAll(PDO::FETCH_ASSOC);
    $numDiferentes = $db->query("SELECT COUNT(*) FROM coleccion")->fetchColumn();
    // COALESCE porque SUM de una tabla vacía devuelve NULL
    $numCopias = $db->query("SELECT COALESCE(SUM(cantidad), 0) FROM coleccion")->fetchColumn();
}
?>
<body style="background-color:<?= $fondo ?>; color:<?= $letras ?>">
<style>a { color: <?= $enlaces ?>; }</style>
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

<form method="post" style="margin-top: 10px;">
    <label for="tema">Tema:</label>
    <select id="tema" name="tema">
        <?php foreach (TEMAS as $t): ?>
            <option value="<?= $t ?>" <?= ($t === $tema) ? 'selected' : '' ?>><?= ucfirst($t) ?></option>
        <?php endforeach; ?>
    </select>
    <input type="submit" name="guardar_tema" value="Guardar">
    <input type="submit" name="borrar_tema" value="Borrar preferencia">
</form>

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
        <?php if (!$identificado): ?>
            <p>Identifícate para añadir esta carta a tu colección.</p>
        <?php elseif ($yaEnColeccion): ?>
            <p>Esta carta ya está en tu colección.</p>
        <?php else: ?>
            <form method="post" style="margin-top: 10px;">
                <label for="nota">Nota (máx. 60 caracteres):</label>
                <input type="text" id="nota" name="nota" maxlength="60"> <br>

                <label for="cantidad">Cantidad (1-99):</label>
                <input type="number" id="cantidad" name="cantidad" min="1" max="99" value="1" required> <br>

                <input type="submit" name="anadir" value="Añadir a la colección">
            </form>
        <?php endif; ?>
    </div>
<?php elseif (isset($_GET['id'])): ?>
    <p>No existe la carta solicitada.</p>
<?php endif; ?>

<?php if ($editar): ?>
    <div style="border: 1px solid gray; padding: 10px; margin-bottom: 10px;">
        <strong>Editando: <?= $editar['nombre'] ?></strong>
        <form method="post" style="margin-top: 10px;">
            <label for="nota">Nota (máx. 60 caracteres):</label>
            <input type="text" id="nota" name="nota" maxlength="60" value="<?= $editar['nota'] ?>"> <br>

            <label for="cantidad">Cantidad (1-99):</label>
            <input type="number" id="cantidad" name="cantidad" min="1" max="99" required value="<?= $editar['cantidad'] ?>"> <br>

            <input type="submit" name="guardar" value="Guardar cambios">
            <a href="ejercicio9.php">Cancelar</a>
        </form>
    </div>
<?php endif; ?>

<?php if ($retirar): ?>
    <div style="border: 1px solid gray; padding: 10px; margin-bottom: 10px;">
        <p>¿Seguro que quieres retirar <strong><?= $retirar['nombre'] ?></strong>
            (<?= $retirar['cantidad'] ?> copias) de tu colección?</p>
        <form method="post">
            <input type="submit" name="confirmar" value="Sí, retirar">
            <a href="ejercicio9.php">No, cancelar</a>
        </form>
    </div>
<?php endif; ?>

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

    <?php if ($identificado): ?>
        <table border="1" cellpadding="6">
            <caption>MI COLECCIÓN (<?= $numDiferentes ?> diferentes · <?= $numCopias ?> copias)</caption>
            <tr>
                <th>Nombre</th>
                <th>Dominio</th>
                <th>Tipo</th>
                <th>Nota</th>
                <th>Cantidad</th>
                <th>Opciones</th>
            </tr>
            <?php if (count($miColeccion) > 0): ?>
                <?php foreach ($miColeccion as $c): ?>
                    <tr>
                        <td><?= $c['nombre'] ?></td>
                        <td><?= $c['dominio'] ?></td>
                        <td><?= $c['tipo'] ?></td>
                        <td><?= $c['nota'] ?></td>
                        <td><?= $c['cantidad'] ?></td>
                        <td>
                            <a href="?editar=<?= $c['id'] ?>&<?= $filtros ?>">Editar</a> |
                            <a href="?retirar=<?= $c['id'] ?>&<?= $filtros ?>">Retirar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6">Tu colección está vacía.</td></tr>
            <?php endif; ?>
        </table>
    <?php else: ?>
        <p>Identifícate para gestionar tu colección.</p>
    <?php endif; ?>
</div>
</body>
