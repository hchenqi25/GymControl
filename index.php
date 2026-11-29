<?php
include 'data.php';

if (isset($_SESSION['login'])) {
    header('Location: home.php');
    exit;
}

$error = '';
if (isset($_POST['usuario'])) {
    foreach ($_SESSION['usuarios'] as $id => $u) {
        if ($u['usuario'] == $_POST['usuario'] && $u['clave'] == $_POST['clave']) {
            $_SESSION['login'] = $id;
            header('Location: home.php');
            exit;
        }
    }
    $error = 'Usuario o contraseña incorrectos.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acceso · GymControl</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="pagina-login">
<main class="tarjeta login">
    <h1>GymControl</h1>
    <p class="sub">Accede a tu cuenta</p>
    <?php if ($error != '') { ?><p class="aviso error"><?php echo $error; ?></p><?php } ?>
    <form method="post">
        <label>Usuario <input type="text" name="usuario" required></label>
        <label>Contraseña <input type="password" name="clave" required></label>
        <button class="btn" type="submit">Entrar</button>
    </form>
    <p class="demo">Prueba: <b>monitor / monitor123</b> (administrador) · <b>carlos / carlos123</b> (usuario)</p>
</main>
</body>
</html>