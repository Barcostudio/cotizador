<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol("admin"); // solo admin puede consultar reportes

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $fecha_inicio = $_GET["fecha_inicio"];
    $fecha_fin = $_GET["fecha_fin"];

    $stmt = $conn->prepare("SELECT * FROM cotizaciones WHERE fecha BETWEEN ? AND ?");
    $stmt->execute([$fecha_inicio, $fecha_fin]);
    $cotizaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "cotizaciones" => $cotizaciones
    ]);
}
?>
