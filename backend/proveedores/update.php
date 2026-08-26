<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol(["admin"]);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST["id"]);
    $nombre = $_POST["nombre"];
    $contacto = $_POST["contacto"];
    $telefono = $_POST["telefono"];
    $email = $_POST["email"];
    $direccion = $_POST["direccion"];

    $stmt = $conn->prepare("UPDATE proveedores SET nombre=?, contacto=?, telefono=?, email=?, direccion=? WHERE id=?");
    $stmt->execute([$nombre, $contacto, $telefono, $email, $direccion, $id]);

    echo json_encode(["status" => "success", "message" => "Proveedor actualizado"]);
}
?>
