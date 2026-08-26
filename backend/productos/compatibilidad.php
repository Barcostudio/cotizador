<?php
require_once("../config.php");
session_start();

if (!isset($_SESSION["user_id"])) {
    echo json_encode(["status" => "error", "message" => "No autorizado"]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $producto_id = isset($_GET["producto_id"]) ? intval($_GET["producto_id"]) : 0;

    if ($producto_id <= 0) {
        echo json_encode(["status" => "error", "message" => "Debe ingresar un producto válido"]);
        exit;
    }

    // Buscar compatibilidad
    $stmt = $conn->prepare("SELECT p.id, p.nombre, p.categoria, p.tipo, m.nombre AS marca, p.distribuidor_id, p.descripcion
                            FROM compatibilidad c
                            INNER JOIN productos p ON c.compatible_con = p.id
                            LEFT JOIN marcas m ON p.marca_id = m.id
                            WHERE c.producto_id = ?");
    $stmt->execute([$producto_id]);

    $compatibles = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "producto_id" => $producto_id,
        "compatibles" => $compatibles
    ]);
}
?>
