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

include 'header.php';
?>
    <h1>Usuarios del gimnasio</h1>
    <div class="tarjeta">
        <table>
            <tr><th>Nombre</th><th>Usuario</th><th>Correo</th><th>Teléfono</th><th></th></tr>
            <?php foreach ($_SESSION['usuarios'] as $id => $u) { ?>
                <?php if ($u['rol'] == 'normal') { ?>
                    <tr>
                        <td><?php echo $u['nombre']; ?></td>
                        <td><?php echo $u['usuario']; ?></td>
                        <td><?php echo $u['email']; ?></td>
                        <td><?php echo $u['telefono']; ?></td>
                        <td><a class="btn btn-sm" href="profile.php?id=<?php echo $id; ?>">Editar datos</a></td>
                    </tr>
                <?php } ?>
            <?php } ?>
        </table>
    </div>
<?php include 'footer.php'; ?>