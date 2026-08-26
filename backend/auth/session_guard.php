<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Validar rol específico
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: no_autorizado.php"); // o redirige a index
    exit();
}
?>
