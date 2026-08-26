<?php
require_once("config.php");

// Verificar si ya existe un admin
$stmt = $conn->query("SELECT COUNT(*) FROM usuarios WHERE rol='admin'");
$existe_admin = $stmt->fetchColumn();

if ($existe_admin == 0) {
    // Crear primer admin
    $nombre = "Admin Principal";
    $email = "admin@miempresa.com";
    $password_hash = password_hash("admin123", PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, 'admin')");
    $stmt->execute([$nombre, $email, $password_hash]);
    echo "Usuario administrador creado: ".$email."<br>";
} else {
    echo "Ya existe un administrador<br>";
}

// Verificar si existe configuración
$stmt = $conn->query("SELECT COUNT(*) FROM configuracion");
$existe_config = $stmt->fetchColumn();

if ($existe_config == 0) {
    $stmt = $conn->prepare("INSERT INTO configuracion 
        (mano_obra_base, utilidad_empresa, utilidad_vendedor, descuento_max, iva, nombre_empresa, direccion, telefono, whatsapp) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([500, 20, 10, 15, 16, "Mi Empresa", "Calle Principal #123", "222-123-4567", "222-987-6543"]);
    echo "Configuración base creada<br>";
} else {
    echo "Ya existe configuración<br>";
}
?>
