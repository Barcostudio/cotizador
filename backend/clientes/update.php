<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST["id"]);
    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $telefono = $_POST["telefono"];
    $direccion = $_POST["direccion"];

    $stmt = $conn->prepare("UPDATE clientes SET nombre=?, email=?, telefono=?, direccion=? WHERE id=?");
    $stmt->execute([$nombre, $email, $telefono, $direccion, $id]);

    echo json_encode(["status" => "success", "message" => "Cliente actualizado"]);
}
?>
