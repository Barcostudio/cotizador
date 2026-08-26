<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol(["admin","supervisor"]);

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $stmt = $conn->query("SELECT id, nombre, email, rol, creado_en FROM usuarios ORDER BY creado_en DESC");
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "usuarios" => $usuarios
    ]);
}
?>
