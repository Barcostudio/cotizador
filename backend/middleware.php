<?php
// Evita el notice si la sesión ya está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function verificarSesion() {
    if (!isset($_SESSION["user_id"])) {
        echo json_encode(["status" => "error", "message" => "No autorizado"]);
        exit;
    }
}

function verificarRol($rolesPermitidos) {
    if (!isset($_SESSION["rol"]) || !in_array($_SESSION["rol"], (array)$rolesPermitidos)) {
        echo json_encode(["status" => "error", "message" => "Acceso denegado"]);
        exit;
    }
}
?>
