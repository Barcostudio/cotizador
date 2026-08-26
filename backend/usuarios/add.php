<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol(["admin"]);

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre   = trim($_POST["nombre"] ?? '');
    $email    = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';
    $rol_id   = intval($_POST["rol_id"] ?? 2); // 2 = vendedor por defecto

    // Validar campos mínimos
    if ($nombre === '' || $email === '' || $password === '') {
        echo json_encode(["status" => "error", "message" => "Todos los campos son obligatorios"]);
        exit;
    }

    // Hash seguro de la contraseña
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    try {
        // ✅ Validar que el correo no exista ya
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo json_encode(["status" => "error", "message" => "El correo ya está registrado"]);
            exit;
        }

        // Insertar usuario
        $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password, rol_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nombre, $email, $passwordHash, $rol_id]);

        echo json_encode(["status" => "success", "message" => "Usuario registrado correctamente"]);
    } catch (Exception $e) {
        // Capturar error SQL genérico
        echo json_encode(["status" => "error", "message" => "Error al registrar usuario: " . $e->getMessage()]);
    }
}
?>
