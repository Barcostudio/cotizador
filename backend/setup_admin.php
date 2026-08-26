<?php
require_once("config.php");

try {
    $email = "admin@miempresa.com";
    $password = "Admin123!";
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // Verificar si ya existe el usuario
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email LIMIT 1");
    $stmt->execute(["email" => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // Actualizar contraseña si ya existe
        $update = $pdo->prepare("UPDATE usuarios SET password = :password, nombre = :nombre, rol = :rol WHERE email = :email");
        $update->execute([
            "password" => $hash,
            "nombre"   => "Administrador",
            "rol"      => "admin",
            "email"    => $email
        ]);
        echo "Usuario admin actualizado correctamente.";
    } else {
        // Insertar nuevo usuario admin
        $insert = $pdo->prepare("INSERT INTO usuarios (nombre, email, password, rol, creado_en) VALUES (:nombre, :email, :password, :rol, NOW())");
        $insert->execute([
            "nombre"   => "Administrador",
            "email"    => $email,
            "password" => $hash,
            "rol"      => "admin"
        ]);
        echo "Usuario admin creado correctamente.";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
