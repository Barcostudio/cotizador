<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol("admin");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $rol = $_POST["rol"];
    $activo = $_POST["activo"];

    $stmt = $conn->prepare("UPDATE usuarios SET nombre=?, email=?, rol=?, activo=? WHERE id=?");
    $stmt->execute([$nombre, $email, $rol, $activo, $id]);

    echo json_encode(["status" => "success", "message" => "Usuario actualizado"]);
}
?>
