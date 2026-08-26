<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol(["admin"]);

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("SELECT id, nombre FROM roles ORDER BY nombre ASC");
    $roles = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["status" => "success", "roles" => $roles]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Error al cargar roles"]);
}
?>
