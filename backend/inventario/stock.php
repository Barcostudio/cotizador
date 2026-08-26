<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $stmt = $conn->query("SELECT p.id, p.nombre, 
        (SELECT COALESCE(SUM(cantidad),0) FROM inventario WHERE producto_id=p.id AND tipo='entrada') -
        (SELECT COALESCE(SUM(cantidad),0) FROM inventario WHERE producto_id=p.id AND tipo='salida') AS stock
        FROM productos p");

    $stock = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "stock" => $stock
    ]);
}
?>
