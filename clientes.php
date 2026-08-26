
<?php require_once("backend/auth/session_guard.php"); ?>
<?php include("menu.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta charset="UTF-8">
  <title>Clientes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
  <h2>Gestión de Clientes</h2>
  <form id="addClienteForm">
    <input type="text" id="nombre" placeholder="Nombre" required>
    <input type="email" id="email" placeholder="Correo" required>
    <input type="text" id="telefono" placeholder="Teléfono">
    <button type="submit">Registrar</button>
  </form>
  <div id="clientesList"></div>
  <script src="js/clientes.js"></script>
</body>
</html>
