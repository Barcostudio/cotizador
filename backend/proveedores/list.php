<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol(["admin"]);

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("SELECT id, nombre, contacto, telefono, email, direccion, api_url, activo, fecha_registro 
                         FROM proveedores 
                         ORDER BY id DESC");
    $proveedores = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "proveedores" => $proveedores
    ]);
} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Error al listar proveedores: " . $e->getMessage()
    ]);
}
?>
