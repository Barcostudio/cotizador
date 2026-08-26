<?php
require_once("auth/session_guard.php");
require_once("config.php");

header('Content-Type: application/json');

try {
    // Conexión PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Consulta usuarios
    $stmt = $pdo->query("SELECT id, nombre, email FROM usuarios");
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($usuarios);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Error de conexión con la base de datos"]);
}
?>
