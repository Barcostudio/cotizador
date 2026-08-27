<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol(["admin"]);

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id        = intval($_POST["id"] ?? 0);
    $nombre    = trim($_POST["nombre"] ?? "");
    $contacto  = trim($_POST["contacto"] ?? "");
    $telefono  = trim($_POST["telefono"] ?? "");
    $email     = trim($_POST["email"] ?? "");
    $direccion = trim($_POST["direccion"] ?? "");
    $api_url   = trim($_POST["api_url"] ?? "");
    $api_key   = trim($_POST["api_key"] ?? "");
    $activo    = isset($_POST["activo"]) ? intval($_POST["activo"]) : 1;

    if ($id <= 0 || $nombre === "") {
        echo json_encode(["status" => "error", "message" => "Datos incompletos para actualizar"]);
        exit;
    }

    try {
        // Validar que el proveedor exista
        $check = $pdo->prepare("SELECT id FROM proveedores WHERE id = ?");
        $check->execute([$id]);
        if ($check->rowCount() === 0) {
            echo json_encode(["status" => "error", "message" => "El proveedor no existe"]);
            exit;
        }

        // Validar duplicado de correo (excluyendo el mismo proveedor)
        if ($email !== '') {
            $stmt = $pdo->prepare("SELECT id FROM proveedores WHERE email = ? AND id != ?");
            $stmt->execute([$email, $id]);
            if ($stmt->fetch()) {
                echo json_encode(["status" => "error", "message" => "El correo ya está registrado por otro proveedor"]);
                exit;
            }
        }

        // Validar duplicado de teléfono (excluyendo el mismo proveedor)
        if ($telefono !== '') {
            $stmt = $pdo->prepare("SELECT id FROM proveedores WHERE telefono = ? AND id != ?");
            $stmt->execute([$telefono, $id]);
            if ($stmt->fetch()) {
                echo json_encode(["status" => "error", "message" => "El teléfono ya está registrado por otro proveedor"]);
                exit;
            }
        }

        // Actualizar proveedor
        $stmt = $pdo->prepare("UPDATE proveedores 
                               SET nombre = ?, contacto = ?, telefono = ?, email = ?, direccion = ?, api_url = ?, api_key = ?, activo = ? 
                               WHERE id = ?");
        $stmt->execute([$nombre, $contacto, $telefono, $email, $direccion, $api_url, $api_key, $activo, $id]);

        echo json_encode(["status" => "success", "message" => "Proveedor actualizado correctamente"]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Error al actualizar proveedor: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Método no permitido"]);
}
?>
