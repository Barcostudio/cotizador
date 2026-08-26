<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();

header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre    = trim($_POST["nombre"] ?? "");
    $email     = trim($_POST["email"] ?? "");
    $telefono  = trim($_POST["telefono"] ?? "");
    $direccion = trim($_POST["direccion"] ?? "");

    if ($nombre === "" || $email === "") {
        echo json_encode(["status" => "error", "message" => "Nombre y correo son obligatorios"]);
        exit;
    }

    try {
        // Validar email único
        $stmt = $pdo->prepare("SELECT id FROM clientes WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo json_encode(["status" => "error", "message" => "El correo ya está registrado"]);
            exit;
        }

        // Validar teléfono único
        if (!empty($telefono)) {
            $stmt = $pdo->prepare("SELECT id FROM clientes WHERE telefono = ?");
            $stmt->execute([$telefono]);
            if ($stmt->fetch()) {
                echo json_encode(["status" => "error", "message" => "El teléfono ya está registrado"]);
                exit;
            }
        }

        // Insertar cliente
        $stmt = $pdo->prepare("INSERT INTO clientes (nombre, email, telefono, direccion) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nombre, $email, $telefono, $direccion]);

        echo json_encode(["status" => "success", "message" => "Cliente registrado correctamente"]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Error al registrar cliente: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Método no permitido"]);
}
