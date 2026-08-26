<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol("admin");

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $stmt = $conn->query("SELECT folio, cliente, subtotal, total, (subtotal-total) AS descuento_aplicado
                          FROM cotizaciones
                          WHERE subtotal > total");
    $descuentos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "descuentos" => $descuentos
    ]);
}
?>
