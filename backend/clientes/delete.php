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
        // Validar que el cliente exista
        $check = $pdo->prepare("SELECT id FROM clientes WHERE id = ?");
        $check->execute([$id]);
        if ($check->rowCount() === 0) {
            echo json_encode(["status" => "error", "message" => "El cliente no existe"]);
            exit;
        }

        // Eliminar cliente (cotizaciones se borran automáticamente si tienes ON DELETE CASCADE)
        $stmt = $pdo->prepare("DELETE FROM clientes WHERE id = ?");
        $stmt->execute([$id]);

        echo json_encode(["status" => "success", "message" => "Cliente eliminado correctamente"]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Error al eliminar cliente: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Método no permitido"]);
}
