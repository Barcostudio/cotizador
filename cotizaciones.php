<?php require_once("backend/auth/session_guard.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cotizaciones</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h2>Gestión de Cotizaciones</h2>
  <form id="addCotizacionForm">
    <input type="text" id="cliente" placeholder="Cliente" required>
    <input type="text" id="producto" placeholder="Producto" required>
    <input type="number" id="cantidad" placeholder="Cantidad" required>
    <button type="submit">Generar Cotización</button>
  </form>
  <div id="cotizacionesList"></div>
  <script src="js/cotizaciones.js"></script>
</body>
</html>
