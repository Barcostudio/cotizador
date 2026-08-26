<?php
require_once("../config.php");
session_start();

// Solo admin puede registrar usuarios
if (!isset($_SESSION["user_id"]) || $_SESSION["rol"] != "admin") {
    echo json_encode(["status" => "error", "message" => "No autorizado"]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $rol = isset($_POST["rol"]) ? $_POST["rol"] : "vendedor";

    // Validar rol permitido
    $roles_permitidos = ["admin","vendedor"];
    if (!in_array($rol, $roles_permitidos)) {
        echo json_encode(["status" => "error", "message" => "Rol inválido"]);
        exit;
    }

    // Hash seguro de contraseña
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nombre, $email, $password_hash, $rol]);

        echo json_encode(["status" => "success", "message" => "Usuario registrado correctamente"]);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Error al registrar: ".$e->getMessage()]);
    }
}
?>
