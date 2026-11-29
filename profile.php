<?php
include 'data.php';
if (!isset($_SESSION['login'])) {
    header('Location: index.php');
    exit;
}
$yo = $_SESSION['usuarios'][$_SESSION['login']];
$mensaje = '';
$tipo = '';

// Por defecto edita sus propios datos
$id = $_SESSION['login'];
// El monitor puede editar a un usuario normal con ?id=N
if ($yo['rol'] == 'admin' && isset($_GET['id']) && isset($_SESSION['usuarios'][$_GET['id']])) {
    if ($_SESSION['usuarios'][$_GET['id']]['rol'] == 'normal') {
        $id = $_GET['id'];
    }
}

if (isset($_POST['nombre'])) {
    if ($_POST['nombre'] == '' || $_POST['email'] == '' || $_POST['telefono'] == '') {
        $mensaje = 'Rellena nombre, correo y teléfono.';
        $tipo = 'error';
    } else {
        $_SESSION['usuarios'][$id]['nombre'] = $_POST['nombre'];
        $_SESSION['usuarios'][$id]['email'] = $_POST['email'];
        $_SESSION['usuarios'][$id]['telefono'] = $_POST['telefono'];
        if ($_POST['clave'] != '') {
            $_SESSION['usuarios'][$id]['clave'] = $_POST['clave'];
        }
        $mensaje = 'Datos guardados.';
        $tipo = 'ok';
    }
}

$yo = $_SESSION['usuarios'][$_SESSION['login']];
$u = $_SESSION['usuarios'][$id];

include 'header.php';
?>
    <h1>Datos de <?php echo $u['nombre']; ?></h1>
    <form method="post" class="tarjeta formulario">
        <label>Nombre <input type="text" name="nombre" value="<?php echo $u['nombre']; ?>"></label>
        <label>Correo <input type="text" name="email" value="<?php echo $u['email']; ?>"></label>
        <label>Teléfono <input type="text" name="telefono" value="<?php echo $u['telefono']; ?>"></label>
        <label>Nueva contraseña (déjala vacía para no cambiarla) <input type="password" name="clave"></label>
        <div class="acciones">
            <button class="btn" type="submit">Guardar</button>
            <?php if ($id != $_SESSION['login']) { ?><a class="btn btn-sec" href="admin_users.php">Volver</a><?php } ?>
        </div>
    </form>
<?php include 'footer.php'; ?>