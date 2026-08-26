<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol(["admin"]);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST["id"]);
    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $rol = $_POST["rol"];

    $stmt = $conn->prepare("UPDATE usuarios SET nombre=?, email=?, rol=? WHERE id=?");
    $stmt->execute([$nombre, $email, $rol, $id]);

    echo json_encode(["status" => "success", "message" => "Usuario actualizado"]);
}
?>
