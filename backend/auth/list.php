<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol("admin");

$stmt = $conn->query("SELECT id, nombre, email, rol, activo FROM usuarios");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "status" => "success",
    "usuarios" => $usuarios
]);
?>
