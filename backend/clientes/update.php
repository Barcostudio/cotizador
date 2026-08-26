<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();

header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id        = intval($_POST["id"] ?? 0);
    $nombre    = trim($_POST["nombre"] ?? "");
    $email     = trim($_POST["email"] ?? "");
    $telefono  = trim($_POST["telefono"] ?? "");
    $direccion = trim($_POST["direccion"] ?? "");

    // Validaciones básicas
    if ($id <= 0 || $nombre === "" || $email === "") {
        echo json_encode([
            "status" => "error",
            "message" => "Datos incompletos para actualizar"
        ]);
        exit;
    }

    try {
        // Validar que el cliente exista
        $check = $pdo->prepare("SELECT id FROM clientes WHERE id = ?");
        $check->execute([$id]);
        if ($check->rowCount() === 0) {
            echo json_encode([
                "status" => "error",
                "message" => "El cliente no existe"
            ]);
            exit;
        }

        // Validar email único (excluyendo el mismo cliente)
        $stmt = $pdo->prepare("SELECT id FROM clientes WHERE email = ? AND id != ?");
        $stmt->execute([$email, $id]);
        if ($stmt->fetch()) {
            echo json_encode(["status" => "error", "message" => "El correo ya está registrado"]);
            exit;
        }

        // Validar teléfono único (excluyendo el mismo cliente)
        if (!empty($telefono)) {
            $stmt = $pdo->prepare("SELECT id FROM clientes WHERE telefono = ? AND id != ?");
            $stmt->execute([$telefono, $id]);
            if ($stmt->fetch()) {
                echo json_encode(["status" => "error", "message" => "El teléfono ya está registrado"]);
                exit;
            }
        }

        // Actualizar cliente
        $stmt = $pdo->prepare("UPDATE clientes 
                               SET nombre = ?, email = ?, telefono = ?, direccion = ? 
                               WHERE id = ?");
        $stmt->execute([$nombre, $email, $telefono, $direccion, $id]);

        echo json_encode([
            "status" => "success",
            "message" => "Cliente actualizado correctamente"
        ]);
    } catch (Exception $e) {
        echo json_encode([
            "status" => "error",
            "message" => "Error al actualizar cliente: " . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Método no permitido"
    ]);
}
