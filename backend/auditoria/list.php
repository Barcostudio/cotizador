<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol(["admin","supervisor"]);

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $stmt = $conn->query("SELECT a.id, u.nombre AS usuario, a.accion, a.detalle, a.ip, a.fecha
                          FROM auditoria a
                          INNER JOIN usuarios u ON a.usuario_id = u.id
                          ORDER BY a.fecha DESC");
    $acciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "auditoria" => $acciones
    ]);
}
?>
