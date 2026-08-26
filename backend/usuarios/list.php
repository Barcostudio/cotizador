<?php
require_once("../config.php");
require_once("../auth/session_guard.php");

header('Content-Type: application/json');

try {
    // Traemos usuarios junto con el nombre del rol
    $stmt = $pdo->query("
        SELECT u.id, u.nombre, u.email, r.nombre AS rol
        FROM usuarios u
        JOIN roles r ON u.rol_id = r.id
        ORDER BY u.id DESC
    ");
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "usuarios" => $usuarios
    ]);
} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Error al cargar usuarios: " . $e->getMessage()
    ]);
}
?>
