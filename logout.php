<?php
include 'data.php';

// Solo quitamos el login; los arrays (rutinas, horarios...) se conservan en la sesión
unset($_SESSION['login']);

header('Location: index.php');
exit;