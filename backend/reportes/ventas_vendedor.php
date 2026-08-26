<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol("admin");

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $stmt = $conn->query("SELECT u.nombre, COUNT(c.id) AS total_cotizaciones, SUM(c.total) AS total_ventas
                          FROM cotizaciones c
                          INNER JOIN usuarios u ON c.usuario_id = u.id
                          GROUP BY u.id");
    $ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "ventas" => $ventas
    ]);
}
?>
