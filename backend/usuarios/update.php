<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol(["admin"]);

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id     = intval($_POST["id"] ?? 0);
    $nombre = trim($_POST["nombre"] ?? '');
    $email  = trim($_POST["email"] ?? '');
    $rol_id = intval($_POST["rol_id"] ?? 2); // 2 = vendedor por defecto

    if ($id <= 0 || $nombre === '' || $email === '') {
        echo json_encode(["status" => "error", "message" => "Datos incompletos para actualizar"]);
        exit;
    }

    try {
        // ✅ Validar que el correo no esté en otro usuario
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
        $stmt->execute([$email, $id]);
        if ($stmt->fetch()) {
            // Si ya existe, no se hace el UPDATE
            echo json_encode(["status" => "error", "message" => "El correo ya está registrado por otro usuario"]);
            exit;
        }

        // Solo si no hay duplicado, se actualiza
        $stmt = $pdo->prepare("UPDATE usuarios SET nombre = ?, email = ?, rol_id = ? WHERE id = ?");
        $stmt->execute([$nombre, $email, $rol_id, $id]);

        echo json_encode(["status" => "success", "message" => "Usuario actualizado correctamente"]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Error al actualizar usuario: " . $e->getMessage()]);
    }
}
?>
