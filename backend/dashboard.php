<?php
// Evita el notice si la sesión ya está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once("config.php");
require_once("middleware.php");

// Verificar sesión y rol
verificarSesion();
verificarRol(["admin","supervisor"]);

$data = [];

try {
    // Cotizaciones recientes
    $stmt = $pdo->query("SELECT folio, total, fecha FROM cotizaciones ORDER BY fecha DESC LIMIT 5");
    $data["cotizaciones"] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Productos bajo stock
    $stmt = $pdo->query("SELECT nombre, stock FROM productos WHERE stock < 5");
    $data["bajo_stock"] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Total clientes
    $stmt = $pdo->query("SELECT COUNT(*) AS total FROM clientes");
    $data["clientes"] = $stmt->fetch(PDO::FETCH_ASSOC);

    // Últimas acciones auditoría
    $stmt = $pdo->query("SELECT u.nombre, a.accion, a.fecha 
                         FROM auditoria a 
                         INNER JOIN usuarios u ON a.usuario_id=u.id 
                         ORDER BY a.fecha DESC LIMIT 5");
    $data["auditoria"] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["status" => "success", "dashboard" => $data]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Error DB: ".$e->getMessage()]);
}
?>
