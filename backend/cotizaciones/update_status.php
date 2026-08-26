<?php
require_once("../config.php");
session_start();

// Solo usuarios logueados
if (!isset($_SESSION["user_id"])) {
    echo json_encode(["status" => "error", "message" => "No autorizado"]);
    exit;
}

// Solo admin puede cambiar estatus
if ($_SESSION["rol"] != "admin") {
    echo json_encode(["status" => "error", "message" => "No autorizado"]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cotizacion_id = $_POST["cotizacion_id"];
    $nuevo_estatus = $_POST["estatus"]; // pendiente, enviada, aceptada, rechazada

    // Validar estatus permitido
    $estatus_permitidos = ["pendiente","enviada","aceptada","rechazada"];
    if (!in_array($nuevo_estatus, $estatus_permitidos)) {
        echo json_encode(["status" => "error", "message" => "Estatus inválido"]);
        exit;
    }

    // Actualizar en BD
    $stmt = $conn->prepare("UPDATE cotizaciones SET estatus=? WHERE id=?");
    $stmt->execute([$nuevo_estatus, $cotizacion_id]);

    echo json_encode(["status" => "success", "message" => "Estatus actualizado"]);
}
?>
