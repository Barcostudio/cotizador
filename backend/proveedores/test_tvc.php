<?php
// Token de TVC (usa el que compartiste)
$tvc_token = "TU_TOKEN_JWT_AQUI"; 

// Endpoint de TVC (ajústalo según documentación)
$url = "https://api.tvc.mx/products?withPrice=true";

// Inicializar cURL
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $tvc_token"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Ejecutar petición
$response = curl_exec($ch);

// Manejo de errores
if ($response === false) {
    die("Error en cURL: " . curl_error($ch));
}

curl_close($ch);

// Imprimir respuesta cruda
header('Content-Type: application/json');
echo $response;
?>
