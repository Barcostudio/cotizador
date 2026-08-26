<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol("admin");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $producto_id = $_POST["producto_id"];
    $compatible_con = $_POST["compatible_con"];

    if (!$producto_id || !$compatible_con) {
        echo json_encode(["status" => "error", "message" => "Datos incompletos"]);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO compatibilidad (producto_id, compatible_con) VALUES (?, ?)");
    $stmt->execute([$producto_id, $compatible_con]);

    echo json_encode(["status" => "success", "message" => "Compatibilidad registrada"]);
}
?>
