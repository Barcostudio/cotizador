<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion();
verificarRol("admin");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mano_obra = $_POST["mano_obra_base"];
    $utilidad_empresa = $_POST["utilidad_empresa"];
    $utilidad_vendedor = $_POST["utilidad_vendedor"];
    $descuento_max = $_POST["descuento_max"];
    $nombre_empresa = $_POST["nombre_empresa"];
    $direccion = $_POST["direccion"];
    $telefono = $_POST["telefono"];
    $whatsapp = $_POST["whatsapp"];

    $stmt = $conn->prepare("UPDATE configuracion SET mano_obra_base=?, utilidad_empresa=?, utilidad_vendedor=?, descuento_max=?, nombre_empresa=?, direccion=?, telefono=?, whatsapp=? WHERE id=1");
    $stmt->execute([$mano_obra, $utilidad_empresa, $utilidad_vendedor, $descuento_max, $nombre_empresa, $direccion, $telefono, $whatsapp]);

    echo json_encode(["status" => "success", "message" => "Configuraci¨®n actualizada"]);
}
?>
