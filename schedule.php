<?php
include 'data.php';
if (!isset($_SESSION['login'])) {
    header('Location: index.php');
    exit;
}
$yo = $_SESSION['usuarios'][$_SESSION['login']];
if ($yo['rol'] != 'normal') {
    header('Location: home.php');
    exit;
}
$mensaje = '';
$tipo = '';

if (isset($_POST['horario'])) {
    $_SESSION['usuarios'][$_SESSION['login']]['horario'] = $_POST['horario'];
    $mensaje = 'Horario guardado.';
    $tipo = 'ok';
    $yo = $_SESSION['usuarios'][$_SESSION['login']];
}

include 'header.php';
?>
    <h1>Elegir horario</h1>
    <form method="post" class="tarjeta">
        <table>
            <tr><th></th><th>Día</th><th>Hora</th><th>Actividad</th></tr>
            <?php foreach ($_SESSION['horarios'] as $id => $h) { ?>
                <tr>
                    <td><input type="radio" name="horario" value="<?php echo $id; ?>" <?php if ($yo['horario'] == $id) { echo 'checked'; } ?>></td>
                    <td><?php echo $h['dia']; ?></td>
                    <td><?php echo $h['inicio']; ?> – <?php echo $h['fin']; ?></td>
                    <td><?php echo $h['actividad']; ?></td>
                </tr>
            <?php } ?>
            <tr>
                <td><input type="radio" name="horario" value="0" <?php if ($yo['horario'] == 0) { echo 'checked'; } ?>></td>
                <td colspan="3">Sin horario</td>
            </tr>
        </table>
        <div class="acciones"><button class="btn" type="submit">Guardar horario</button></div>
    </form>
<?php include 'footer.php'; ?>