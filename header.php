<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GymControl</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="barra">
     <span class="logo"><a href="index.php">GymControl</a></span>
    <nav>
        <a href="home.php">Inicio</a>
        <?php if ($yo['rol'] == 'admin') { ?>
            <a href="admin_routines.php">Rutinas</a>
            <a href="admin_schedules.php">Horarios</a>
            <a href="admin_users.php">Usuarios</a>
        <?php } else { ?>
            <a href="schedule.php">Mi horario</a>
        <?php } ?>
        <a href="profile.php">Mis datos</a>
    </nav>
    <div class="sesion">
        <span><?php echo $yo['nombre']; ?> (<?php echo $yo['rol']; ?>)</span>
        <a class="btn btn-salir" href="logout.php">Cerrar sesión</a>
    </div>
</header>
<main>
    <?php if ($mensaje != '') { ?>
    <p class="aviso <?php echo $tipo; ?>"><?php echo $mensaje; ?></p>
<?php } ?>
