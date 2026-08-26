<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol(["admin"]);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $producto_id = intval($_POST["producto_id"]);
    $proveedor_id = intval($_POST["proveedor_id"]);

    $stmt = $conn->prepare("UPDATE productos SET distribuidor_id=? WHERE id=?");
    $stmt->execute([$proveedor_id, $producto_id]);

    echo json_encode(["status" => "success", "message" => "Producto vinculado a proveedor"]);
}
?>
