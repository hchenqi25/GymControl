<?php
include 'data.php';
if (!isset($_SESSION['login'])) {
    header('Location: index.php');
    exit;
}
$yo = $_SESSION['usuarios'][$_SESSION['login']];
$mensaje = '';
$tipo = '';

include 'header.php';
?>
    <h1>Hola, <?php echo $yo['nombre']; ?></h1>

<?php if ($yo['rol'] == 'admin') { ?>
    <?php
    $socios = 0;
    foreach ($_SESSION['usuarios'] as $u) {
        if ($u['rol'] == 'normal') {
            $socios++;
        }
    }
    ?>
    <div class="rejilla">
        <a class="tarjeta enlace" href="admin_routines.php"><h2><?php echo count($_SESSION['rutinas']); ?></h2><p>Rutinas</p></a>
        <a class="tarjeta enlace" href="admin_schedules.php"><h2><?php echo count($_SESSION['horarios']); ?></h2><p>Horarios</p></a>
        <a class="tarjeta enlace" href="admin_users.php"><h2><?php echo $socios; ?></h2><p>Usuarios</p></a>
    </div>
<?php } else { ?>
    <div class="tarjeta">
        <h2>Tu horario</h2>
        <?php if (isset($_SESSION['horarios'][$yo['horario']])) {
            $h = $_SESSION['horarios'][$yo['horario']]; ?>
            <p><b><?php echo $h['dia']; ?></b>, de <?php echo $h['inicio']; ?> a <?php echo $h['fin']; ?> · <?php echo $h['actividad']; ?></p>
            <?php if (isset($_SESSION['rutinas'][$h['rutina']])) {
                $r = $_SESSION['rutinas'][$h['rutina']]; ?>
                <h3>Rutina: <?php echo $r['nombre']; ?></h3>
                <ul>
                    <?php foreach ($r['ejercicios'] as $ej) { ?>
                        <li><?php echo $ej['nombre']; ?> — <?php echo $ej['series']; ?> × <?php echo $ej['repeticiones']; ?></li>
                    <?php } ?>
                </ul>
            <?php } ?>
        <?php } else { ?>
            <p>Aún no has elegido horario.</p>
        <?php } ?>
        <a class="btn" href="schedule.php">Elegir / cambiar horario</a>
    </div>
<?php } ?>
<?php include 'footer.php'; ?>