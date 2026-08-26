<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();

header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $cliente_id = intval($_GET["cliente_id"] ?? 0);

    if ($cliente_id <= 0) {
        echo json_encode([
            "status" => "error",
            "message" => "ID de cliente inválido"
        ]);
        exit;
    }

    try {
        // Validar que el cliente exista
        $check = $pdo->prepare("SELECT id FROM clientes WHERE id = ?");
        $check->execute([$cliente_id]);
        if ($check->rowCount() === 0) {
            echo json_encode([
                "status" => "error",
                "message" => "El cliente no existe"
            ]);
            exit;
        }

        // Obtener cotizaciones
        $stmt = $pdo->prepare("SELECT c.id, c.folio, c.subtotal, c.iva, c.total, c.fecha, c.estatus
                               FROM cotizaciones c
                               WHERE c.cliente_id = ?
                               ORDER BY c.fecha DESC");
        $stmt->execute([$cliente_id]);
        $cotizaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "status" => "success",
            "cliente_id" => $cliente_id,
            "cotizaciones" => $cotizaciones
        ]);
    } catch (Exception $e) {
        echo json_encode([
            "status" => "error",
            "message" => "Error al obtener historial: " . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Método no permitido"
    ]);
}
