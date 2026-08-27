<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol(["admin"]);

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre    = trim($_POST["nombre"] ?? '');
    $contacto  = trim($_POST["contacto"] ?? '');
    $telefono  = trim($_POST["telefono"] ?? '');
    $email     = trim($_POST["email"] ?? '');
    $direccion = trim($_POST["direccion"] ?? '');
    $api_url   = trim($_POST["api_url"] ?? '');
    $api_key   = trim($_POST["api_key"] ?? '');
    $activo    = isset($_POST["activo"]) ? intval($_POST["activo"]) : 1;

    if ($nombre === '') {
        echo json_encode(["status" => "error", "message" => "El nombre es obligatorio"]);
        exit;
    }

    try {
        // Validar duplicado de correo
        if ($email !== '') {
            $stmt = $pdo->prepare("SELECT id FROM proveedores WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                echo json_encode(["status" => "error", "message" => "El correo ya está registrado"]);
                exit;
            }
        }

        // Validar duplicado de teléfono
        if ($telefono !== '') {
            $stmt = $pdo->prepare("SELECT id FROM proveedores WHERE telefono = ?");
            $stmt->execute([$telefono]);
            if ($stmt->fetch()) {
                echo json_encode(["status" => "error", "message" => "El teléfono ya está registrado"]);
                exit;
            }
        }

        // Insertar proveedor
        $stmt = $pdo->prepare("INSERT INTO proveedores 
            (nombre, contacto, telefono, email, direccion, api_url, api_key, activo) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $contacto, $telefono, $email, $direccion, $api_url, $api_key, $activo]);

        echo json_encode(["status" => "success", "message" => "Proveedor registrado correctamente"]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Error al registrar proveedor: " . $e->getMessage()]);
    }
}
?>
