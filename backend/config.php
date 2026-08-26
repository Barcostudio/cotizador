<?php
$host = "127.0.0.1";
$port = "3306"; // cámbialo si tu MySQL usa otro puerto
$dbname = "cotizador";
$user = "root";
$pass = "";

try {
    // Usamos $pdo como nombre estándar en todo el proyecto
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET NAMES utf8mb4");
} catch (PDOException $e) {
    echo json_encode(["status"=>"error","message"=>"Error DB: ".$e->getMessage()]);
    exit;
}
?>
