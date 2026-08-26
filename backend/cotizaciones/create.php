<?php
require_once("../config.php");
require_once("../middleware.php");

verificarSesion(); // cualquier usuario logueado puede crear cotización

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cliente = $_POST["cliente"];
    $productos = $_POST["productos"]; // array con id, cantidad, precio distribuidor
    $aplicar_descuento = isset($_POST["descuento"]) ? floatval($_POST["descuento"]) : 0;

    // 🔍 Validar compatibilidad entre productos seleccionados
    foreach ($productos as $p) {
        $producto_id = intval($p["id"]);

        foreach ($productos as $otro) {
            if ($producto_id == $otro["id"]) continue;

            $stmt = $conn->prepare("SELECT COUNT(*) 
                                    FROM compatibilidad 
                                    WHERE producto_id=? AND compatible_con=?");
            $stmt->execute([$producto_id, intval($otro["id"])]);
            $es_compatible = $stmt->fetchColumn();

            if ($es_compatible == 0) {
                echo json_encode([
                    "status" => "error",
                    "message" => "El producto ".$producto_id." no es compatible con ".$otro["id"]
                ]);
                exit;
            }
        }
    }

    // Obtener configuración
    $stmt = $conn->query("SELECT * FROM configuracion LIMIT 1");
    $config = $stmt->fetch(PDO::FETCH_ASSOC);

    $mano_obra_base = $config["mano_obra_base"];
    $utilidad_total = $config["utilidad_total"];
    $descuento_max = $config["descuento_max"];
    $iva = $config["iva"];

    $subtotal = 0;
    $detalle = [];

    // Calcular materiales con utilidad
    foreach ($productos as $p) {
        $precio_distribuidor = floatval($p["precio"]);
        $cantidad = intval($p["cantidad"]);
        $precio_final = $precio_distribuidor * (1 + ($utilidad_total / 100));
        $subtotal += $precio_final * $cantidad;

        $detalle[] = [
            "producto_id" => $p["id"],
            "cantidad" => $cantidad,
            "precio_distribuidor" => $precio_distribuidor,
            "precio_final" => $precio_final
        ];
    }

    // Sumar mano de obra (ejemplo: por cámara)
    $subtotal += $mano_obra_base * count($productos);

    // Aplicar descuento si está dentro del límite
    if ($aplicar_descuento > 0 && $aplicar_descuento <= $descuento_max) {
        $subtotal = $subtotal * (1 - ($aplicar_descuento / 100));
    }

    // Calcular IVA y total
    $iva_calc = $subtotal * ($iva / 100);
    $total = $subtotal + $iva_calc;

    // Generar folio único
    $folio = "COT-" . time();

    // Insertar cotización
    $stmt = $conn->prepare("INSERT INTO cotizaciones (cliente, subtotal, iva, total, folio) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$cliente, $subtotal, $iva_calc, $total, $folio]);
    $cotizacion_id = $conn->lastInsertId();

    // Insertar detalle
    foreach ($detalle as $d) {
        $stmt = $conn->prepare("INSERT INTO cotizacion_detalle (cotizacion_id, producto_id, cantidad, precio_distribuidor, precio_final) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$cotizacion_id, $d["producto_id"], $d["cantidad"], $d["precio_distribuidor"], $d["precio_final"]]);
    }

    echo json_encode([
        "status" => "success",
        "message" => "Cotización generada",
        "folio" => $folio,
        "subtotal" => $subtotal,
        "iva" => $iva_calc,
        "total" => $total
    ]);
}
?>
