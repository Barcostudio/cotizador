<?php
require_once("../config.php");

function registrarAccion($usuario_id, $accion, $detalle = "") {
    global $conn;
    $ip = $_SERVER["REMOTE_ADDR"]; // Captura la IP del cliente
    $stmt = $conn->prepare("INSERT INTO auditoria (usuario_id, accion, detalle, ip) VALUES (?, ?, ?, ?)");
    $stmt->execute([$usuario_id, $accion, $detalle, $ip]);
}
?>
