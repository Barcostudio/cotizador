<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol("admin");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];

    $stmt = $conn->prepare("UPDATE usuarios SET activo=0 WHERE id=?");
    $stmt->execute([$id]);

    echo json_encode(["status" => "success", "message" => "Usuario desactivado"]);
}
?>
