<?php
session_start();

// Destruir sesión
$_SESSION = [];
session_unset();
session_destroy();

// Redirigir al login
header("Location: /cotizador/login.php");
exit;
?>
