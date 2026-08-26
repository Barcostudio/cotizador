<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $telefono = $_POST["telefono"];
    $direccion = $_POST["direccion"];

    $stmt = $conn->prepare("INSERT INTO clientes (nombre, email, telefono, direccion) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nombre, $email, $telefono, $direccion]);

    echo json_encode(["status" => "success", "message" => "Cliente registrado"]);
}
?>
