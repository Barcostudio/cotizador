<?php
require_once("../config.php");
session_start();

if (!isset($_SESSION["user_id"])) {
    echo json_encode(["status" => "error", "message" => "No autorizado"]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $query = isset($_GET["q"]) ? $_GET["q"] : "";

    if ($query == "") {
        echo json_encode(["status" => "error", "message" => "Debe ingresar un modelo o nombre"]);
        exit;
    }

    // Buscar por nombre o distribuidor_id
    $stmt = $conn->prepare("SELECT p.id, p.nombre, p.categoria, p.tipo, m.nombre AS marca, p.distribuidor_id, p.descripcion 
                            FROM productos p 
                            LEFT JOIN marcas m ON p.marca_id = m.id
                            WHERE p.nombre LIKE ? OR p.distribuidor_id LIKE ?");
    $like = "%".$query."%";
    $stmt->execute([$like, $like]);

    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "results" => $productos
    ]);
}
?>
