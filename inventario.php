<?php require_once("backend/auth/session_guard.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Inventario</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h2>Gestión de Inventario</h2>
  <form id="addInventarioForm">
    <input type="text" id="producto" placeholder="Producto" required>
    <input type="number" id="cantidad" placeholder="Cantidad" required>
    <select id="tipo">
      <option value="entrada">Entrada</option>
      <option value="salida">Salida</option>
    </select>
    <button type="submit">Registrar</button>
  </form>
  <div id="inventarioList"></div>
  <script src="js/inventario.js"></script>
</body>
</html>
