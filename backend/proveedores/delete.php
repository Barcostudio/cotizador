<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol(["admin"]);

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = intval($_POST["id"] ?? 0);

    if ($id <= 0) {
        echo json_encode(["status" => "error", "message" => "ID inválido"]);
        exit;
    }

    try {
        // Validar que el proveedor exista
        $check = $pdo->prepare("SELECT id FROM proveedores WHERE id = ?");
        $check->execute([$id]);
        if ($check->rowCount() === 0) {
            echo json_encode(["status" => "error", "message" => "El proveedor no existe"]);
            exit;
        }

        // Baja lógica: marcar como inactivo
        $stmt = $pdo->prepare("UPDATE proveedores SET activo = 0 WHERE id = ?");
        $stmt->execute([$id]);

        echo json_encode(["status" => "success", "message" => "Proveedor desactivado correctamente"]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Error al desactivar proveedor: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Método no permitido"]);
}
?>
