<?php require_once("backend/auth/session_guard.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Proveedores</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
  <?php include("menu.php"); ?>
  <h2>Gestión de Proveedores</h2>
  <form id="addProveedorForm">
    <input type="text" id="nombre" placeholder="Nombre" required>
    <input type="email" id="email" placeholder="Correo" required>
    <input type="text" id="telefono" placeholder="Teléfono">
    <button type="submit">Registrar</button>
  </form>
  <div id="proveedoresList"></div>
  <?php include("footer.php"); ?>
  <script src="js/proveedores.js"></script>
</body>
</html>
