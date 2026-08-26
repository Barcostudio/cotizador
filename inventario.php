<?php require_once("backend/auth/session_guard.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inventario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
  <?php include("menu.php"); ?>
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
  <?php include("footer.php"); ?>
  <script src="js/inventario.js"></script>
</body>
</html>
