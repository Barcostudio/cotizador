<?php
require_once("../config.php"); // conexión PDO
require_once("../middleware.php");

verificarSesion();
verificarRol(["admin"]);

header('Content-Type: application/json');

// Token de TVC
$tvc_token = "TU_TOKEN_JWT_AQUI"; // reemplaza con el tuyo

// Endpoint de TVC (ajústalo según documentación)
$url = "https://api.tvc.mx/products?withPrice=true";

try {
    // Llamada al API
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $tvc_token"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    if ($response === false) {
        throw new Exception("Error en cURL: " . curl_error($ch));
    }
    curl_close($ch);

    $data = json_decode($response, true);

    if (!isset($data['products'])) {
        echo json_encode(["status" => "error", "message" => "No se recibieron productos desde TVC"]);
        exit;
    }

    $count = 0;
    foreach ($data['products'] as $p) {
        $id_tvc = $p['id'];
        $nombre = $p['name'];
        $precio = $p['distributor_price'] ?? 0;
        $stock  = $p['stock'] ?? 0;

        // Insertar o actualizar
        $stmt = $pdo->prepare("INSERT INTO productos (id_tvc, nombre, precio, stock)
                               VALUES (?, ?, ?, ?)
                               ON DUPLICATE KEY UPDATE
                               nombre = VALUES(nombre),
                               precio = VALUES(precio),
                               stock = VALUES(stock)");
        $stmt->execute([$id_tvc, $nombre, $precio, $stock]);
        $count++;
    }

    echo json_encode(["status" => "success", "message" => "Sincronización completada", "total" => $count]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Error en sincronización: " . $e->getMessage()]);
}
?>
