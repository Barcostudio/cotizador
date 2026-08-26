<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Verifica que haya sesión iniciada
 */
function verificarSesion() {
    if (!isset($_SESSION["user_id"])) {
        echo json_encode(["status" => "error", "message" => "No autorizado"]);
        exit;
    }
}

/**
 * Verifica que el rol del usuario esté dentro de los permitidos
 * @param array $rolesPermitidos Ejemplo: ["admin","vendedor"]
 */
function verificarRol($rolesPermitidos) {
    if (!isset($_SESSION["rol"]) || !in_array($_SESSION["rol"], (array)$rolesPermitidos)) {
        echo json_encode(["status" => "error", "message" => "Acceso denegado"]);
        exit;
    }
}
?>
