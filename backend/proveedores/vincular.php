<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol(["admin"]);

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $producto_id  = intval($_POST["producto_id"] ?? 0);
    $proveedor_id = intval($_POST["proveedor_id"] ?? 0);

    if ($producto_id <= 0 || $proveedor_id <= 0) {
        echo json_encode(["status" => "error", "message" => "Datos inválidos para vincular"]);
        exit;
    }

    try {
        // Validar que el producto exista
        $checkProd = $pdo->prepare("SELECT id FROM productos WHERE id = ?");
        $checkProd->execute([$producto_id]);
        if ($checkProd->rowCount() === 0) {
            echo json_encode(["status" => "error", "message" => "El producto no existe"]);
            exit;
        }

        // Validar que el proveedor exista
        $checkProv = $pdo->prepare("SELECT id FROM proveedores WHERE id = ?");
        $checkProv->execute([$proveedor_id]);
        if ($checkProv->rowCount() === 0) {
            echo json_encode(["status" => "error", "message" => "El proveedor no existe"]);
            exit;
        }

        // Vincular producto con proveedor
        $stmt = $pdo->prepare("UPDATE productos SET distribuidor_id = ? WHERE id = ?");
        $stmt->execute([$proveedor_id, $producto_id]);

        echo json_encode(["status" => "success", "message" => "Producto vinculado correctamente"]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Error al vincular: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Método no permitido"]);
}
?>
