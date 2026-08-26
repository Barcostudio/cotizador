<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();

header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = intval($_POST["id"] ?? 0);

    if ($id <= 0) {
        echo json_encode(["status" => "error", "message" => "ID de cliente inválido"]);
        exit;
    }

    try {
        // Primero eliminamos cotizaciones asociadas (si aplica)
        $stmt = $conn->prepare("DELETE FROM cotizaciones WHERE cliente_id = ?");
        $stmt->execute([$id]);

        // Luego eliminamos el cliente
        $stmt = $conn->prepare("DELETE FROM clientes WHERE id = ?");
        $stmt->execute([$id]);

        echo json_encode(["status" => "success", "message" => "Cliente eliminado correctamente"]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Error al eliminar cliente: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Método no permitido"]);
}
