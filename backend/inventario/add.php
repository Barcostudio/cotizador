<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol(["admin","supervisor"]);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $producto_id = intval($_POST["producto_id"]);
    $cantidad = intval($_POST["cantidad"]);
    $tipo = $_POST["tipo"]; // entrada o salida
    $usuario_id = $_SESSION["user_id"];

    if ($cantidad <= 0 || !in_array($tipo, ["entrada","salida"])) {
        echo json_encode(["status" => "error", "message" => "Datos inválidos"]);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO inventario (producto_id, cantidad, tipo, usuario_id) VALUES (?, ?, ?, ?)");
    $stmt->execute([$producto_id, $cantidad, $tipo, $usuario_id]);

    echo json_encode(["status" => "success", "message" => "Movimiento registrado"]);
}
?>
