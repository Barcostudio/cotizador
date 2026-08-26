<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $cliente_id = intval($_GET["cliente_id"]);

    $stmt = $conn->prepare("SELECT c.id, c.folio, c.subtotal, c.iva, c.total, c.fecha
                            FROM cotizaciones c
                            WHERE c.cliente_id = ?
                            ORDER BY c.fecha DESC");
    $stmt->execute([$cliente_id]);
    $cotizaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "cliente_id" => $cliente_id,
        "cotizaciones" => $cotizaciones
    ]);
}
?>
