<?php
include 'data.php';
if (!isset($_SESSION['login'])) {
    header('Location: index.php');
    exit;
}
$yo = $_SESSION['usuarios'][$_SESSION['login']];
if ($yo['rol'] != 'admin') {
    header('Location: home.php');
    exit;
}
$mensaje = '';
$tipo = '';

// Crear rutina
if (isset($_POST['nombre'])) {
    $ejercicios = [];
    for ($i = 0; $i < 6; $i++) {
        if ($_POST['ej_nombre'][$i] != '') {
            $ejercicios[] = [
                'nombre' => $_POST['ej_nombre'][$i],
                'series' => $_POST['ej_series'][$i],
                'repeticiones' => $_POST['ej_reps'][$i],
            ];
        }
    }

    if ($_POST['nombre'] == '') {
        $mensaje = 'El nombre de la rutina es obligatorio.';
        $tipo = 'error';
    } elseif (count($ejercicios) == 0) {
        $mensaje = 'Añade al menos un ejercicio.';
        $tipo = 'error';
    } else {
        $_SESSION['rutinas'][] = [
            'nombre' => $_POST['nombre'],
            'descripcion' => $_POST['descripcion'],
            'ejercicios' => $ejercicios,
        ];
        $mensaje = 'Rutina creada.';
        $tipo = 'ok';
    }
}

// Eliminar rutina
if (isset($_GET['borrar'])) {
    $borrar = $_GET['borrar'];
    unset($_SESSION['rutinas'][$borrar]);
    foreach ($_SESSION['horarios'] as $id => $h) {
        if ($h['rutina'] == $borrar) {
            $_SESSION['horarios'][$id]['rutina'] = 0;
        }
    }
    $mensaje = 'Rutina eliminada.';
    $tipo = 'ok';
}

include 'header.php';
?>
    <h1>Rutinas de ejercicios</h1>

    <form method="post" class="tarjeta formulario">
        <h2>Nueva rutina</h2>
        <label>Nombre <input type="text" name="nombre"></label>
        <label>Descripción <textarea name="descripcion" rows="2"></textarea></label>
        <table>
            <tr><th>Ejercicio</th><th>Series</th><th>Repeticiones</th></tr>
            <?php for ($i = 0; $i < 6; $i++) { ?>
                <tr>
                    <td><input type="text" name="ej_nombre[]"></td>
                    <td><input type="number" name="ej_series[]" min="1"></td>
                    <td><input type="number" name="ej_reps[]" min="1"></td>
                </tr>
            <?php } ?>
        </table>
        <p class="nota">Las filas vacías se ignoran.</p>
        <div class="acciones"><button class="btn" type="submit">Crear rutina</button></div>
    </form>

<?php foreach ($_SESSION['rutinas'] as $id => $r) { ?>
    <div class="tarjeta">
        <h2><?php echo $r['nombre']; ?></h2>
        <p><?php echo $r['descripcion']; ?></p>
        <ul>
            <?php foreach ($r['ejercicios'] as $ej) { ?>
                <li><?php echo $ej['nombre']; ?> — <?php echo $ej['series']; ?> × <?php echo $ej['repeticiones']; ?></li>
            <?php } ?>
        </ul>
        <a class="btn btn-sm btn-peligro" href="admin_routines.php?borrar=<?php echo $id; ?>">Eliminar</a>
    </div>
<?php } ?>
<?php include 'footer.php'; ?>