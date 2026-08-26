<?php
require_once("../auth/session_guard.php");
require_once("../config.php"); // conexión PDO

header("Content-Type: application/json; charset=UTF-8");

try {
    $stmt = $pdo->query("SELECT id, nombre, email, telefono, direccion, fecha_registro 
                         FROM clientes 
                         ORDER BY fecha_registro DESC");
    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($clientes)) {
        echo json_encode([
            "status" => "success",
            "clientes" => [],
            "message" => "No hay clientes registrados"
        ]);
    } else {
        echo json_encode([
            "status" => "success",
            "clientes" => $clientes
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Error al obtener clientes: " . $e->getMessage()
    ]);
}
