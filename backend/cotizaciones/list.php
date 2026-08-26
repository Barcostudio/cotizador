<?php
require_once("../config.php");
session_start();

if (!isset($_SESSION["user_id"])) {
    echo json_encode(["status" => "error", "message" => "No autorizado"]);
    exit;
}

$user_id = $_SESSION["user_id"];
$rol = $_SESSION["rol"];

if ($rol == "admin") {
    // Admin ve todas las cotizaciones
    $stmt = $conn->query("SELECT * FROM cotizaciones ORDER BY fecha DESC");
} else {
    // Vendedor ve solo las suyas
    $stmt = $conn->prepare("SELECT * FROM cotizaciones WHERE cliente = ? ORDER BY fecha DESC");
    $stmt->execute([$user_id]);
}

$cotizaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($cotizaciones);
?>
