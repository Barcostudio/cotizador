<?php
require_once("../config.php");
require_once("../lib/fpdf/fpdf.php"); // asegúrate de subir la librería FPDF a /backend/lib/fpdf/

session_start();

if (!isset($_SESSION["user_id"])) {
    echo "No autorizado";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $cotizacion_id = isset($_GET["cotizacion_id"]) ? intval($_GET["cotizacion_id"]) : 0;

    if ($cotizacion_id <= 0) {
        echo "Cotización inválida";
        exit;
    }

    // Obtener configuración
    $stmt = $conn->query("SELECT * FROM configuracion LIMIT 1");
    $config = $stmt->fetch(PDO::FETCH_ASSOC);

    // Obtener cotización
    $stmt = $conn->prepare("SELECT * FROM cotizaciones WHERE id=?");
    $stmt->execute([$cotizacion_id]);
    $cotizacion = $stmt->fetch(PDO::FETCH_ASSOC);

    // Obtener detalle
    $stmt = $conn->prepare("SELECT d.*, p.nombre, p.descripcion 
                            FROM cotizacion_detalle d 
                            INNER JOIN productos p ON d.producto_id = p.id
                            WHERE d.cotizacion_id=?");
    $stmt->execute([$cotizacion_id]);
    $detalle = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Crear PDF
    $pdf = new FPDF();
    $pdf->AddPage();

    // Logo
    if (!empty($config["logo"])) {
        $pdf->Image("../uploads/".$config["logo"],10,10,40);
    }

    // Encabezado empresa
    $pdf->SetFont("Arial","B",14);
    $pdf->Cell(0,10,$config["nombre_empresa"],0,1,"C");
    $pdf->SetFont("Arial","",10);
    $pdf->Cell(0,5,$config["direccion"],0,1,"C");
    $pdf->Cell(0,5,"Tel: ".$config["telefono"]." | WhatsApp: ".$config["whatsapp"],0,1,"C");
    $pdf->Ln(10);

    // Datos cotización
    $pdf->SetFont("Arial","B",12);
    $pdf->Cell(0,10,"Cotización: ".$cotizacion["folio"],0,1);
    $pdf->SetFont("Arial","",10);
    $pdf->Cell(0,5,"Cliente: ".$cotizacion["cliente"],0,1);
    $pdf->Cell(0,5,"Fecha: ".$cotizacion["fecha"],0,1);
    $pdf->Ln(10);

    // Tabla detalle
    $pdf->SetFont("Arial","B",10);
    $pdf->Cell(80,10,"Producto",1);
    $pdf->Cell(30,10,"Cantidad",1);
    $pdf->Cell(40,10,"Precio Unitario",1);
    $pdf->Cell(40,10,"Total",1);
    $pdf->Ln();

    $pdf->SetFont("Arial","",10);
    foreach ($detalle as $d) {
        $pdf->Cell(80,10,$d["nombre"],1);
        $pdf->Cell(30,10,$d["cantidad"],1,0,"C");
        $pdf->Cell(40,10,"$".number_format($d["precio_final"],2),1,0,"R");
        $pdf->Cell(40,10,"$".number_format($d["precio_final"]*$d["cantidad"],2),1,0,"R");
        $pdf->Ln();
    }

    // Totales
    $pdf->Ln(5);
    $pdf->Cell(0,5,"Subtotal: $".number_format($cotizacion["subtotal"],2),0,1,"R");
    $pdf->Cell(0,5,"IVA: $".number_format($cotizacion["iva"],2),0,1,"R");
    $pdf->Cell(0,5,"Total: $".number_format($cotizacion["total"],2),0,1,"R");

    // Salida
    $pdf->Output("I","cotizacion_".$cotizacion["folio"].".pdf");
}
?>
