<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol(["admin","supervisor"]);

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $producto_id = intval($_GET["producto_id"]);

    $stmt = $conn->prepare("SELECT i.id, i.tipo, i.cantidad, i.fecha, u.nombre AS usuario
                            FROM inventario i
                            INNER JOIN usuarios u ON i.usuario_id = u.id
                            WHERE i.producto_id = ?
                            ORDER BY i.fecha DESC");
    $stmt->execute([$producto_id]);
    $movimientos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "producto_id" => $producto_id,
        "historial" => $movimientos
    ]);
}
?>
