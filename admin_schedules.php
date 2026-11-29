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

// Crear horario
if (isset($_POST['dia'])) {
    if ($_POST['inicio'] == '' || $_POST['fin'] == '' || $_POST['actividad'] == '') {
        $mensaje = 'Rellena hora de inicio, hora de fin y actividad.';
        $tipo = 'error';
    } elseif ($_POST['fin'] <= $_POST['inicio']) {
        $mensaje = 'La hora de fin debe ser posterior a la de inicio.';
        $tipo = 'error';
    } else {
        $_SESSION['horarios'][] = [
            'dia' => $_POST['dia'],
            'inicio' => $_POST['inicio'],
            'fin' => $_POST['fin'],
            'actividad' => $_POST['actividad'],
            'rutina' => $_POST['rutina'],
        ];
        $mensaje = 'Horario creado.';
        $tipo = 'ok';
    }
}

// Eliminar horario
if (isset($_GET['borrar'])) {
    $borrar = $_GET['borrar'];
    unset($_SESSION['horarios'][$borrar]);
    foreach ($_SESSION['usuarios'] as $id => $u) {
        if ($u['horario'] == $borrar) {
            $_SESSION['usuarios'][$id]['horario'] = 0;
        }
    }
    $mensaje = 'Horario eliminado.';
    $tipo = 'ok';
}

include 'header.php';
?>
    <h1>Horarios por día de la semana</h1>

    <form method="post" class="tarjeta formulario">
        <h2>Nuevo horario</h2>
        <label>Día
            <select name="dia">
                <?php foreach ($dias as $d) { ?>
                    <option><?php echo $d; ?></option>
                <?php } ?>
            </select>
        </label>
        <label>Hora de inicio <input type="time" name="inicio"></label>
        <label>Hora de fin <input type="time" name="fin"></label>
        <label>Actividad <input type="text" name="actividad"></label>
        <label>Rutina
            <select name="rutina">
                <option value="0">Sin rutina</option>
                <?php foreach ($_SESSION['rutinas'] as $id => $r) { ?>
                    <option value="<?php echo $id; ?>"><?php echo $r['nombre']; ?></option>
                <?php } ?>
            </select>
        </label>
        <div class="acciones"><button class="btn" type="submit">Crear horario</button></div>
    </form>

    <div class="tarjeta">
        <h2>Horarios existentes</h2>
        <table>
            <tr><th>Día</th><th>Hora</th><th>Actividad</th><th>Rutina</th><th></th></tr>
            <?php foreach ($_SESSION['horarios'] as $id => $h) { ?>
                <tr>
                    <td><?php echo $h['dia']; ?></td>
                    <td><?php echo $h['inicio']; ?> – <?php echo $h['fin']; ?></td>
                    <td><?php echo $h['actividad']; ?></td>
                    <td><?php if (isset($_SESSION['rutinas'][$h['rutina']])) { echo $_SESSION['rutinas'][$h['rutina']]['nombre']; } else { echo '—'; } ?></td>
                    <td><a class="btn btn-sm btn-peligro" href="admin_schedules.php?borrar=<?php echo $id; ?>">Eliminar</a></td>
                </tr>
            <?php } ?>
        </table>
    </div>
<?php include 'footer.php'; ?>