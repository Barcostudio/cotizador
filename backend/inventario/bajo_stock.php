<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol(["admin","supervisor"]);

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $umbral = isset($_GET["umbral"]) ? intval($_GET["umbral"]) : 5;

    $stmt = $conn->prepare("SELECT p.id, p.nombre,
        (SELECT COALESCE(SUM(cantidad),0) FROM inventario WHERE producto_id=p.id AND tipo='entrada') -
        (SELECT COALESCE(SUM(cantidad),0) FROM inventario WHERE producto_id=p.id AND tipo='salida') AS stock
        FROM productos p
        HAVING stock <= ?");
    $stmt->execute([$umbral]);
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "bajo_stock" => $productos
    ]);
}
?>
