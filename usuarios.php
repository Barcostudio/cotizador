<?php require_once("backend/auth/session_guard.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Usuarios</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h2>Gestión de Usuarios</h2>
  <form id="addUserForm">
    <input type="text" id="nombre" placeholder="Nombre" required>
    <input type="email" id="email" placeholder="Correo" required>
    <input type="password" id="password" placeholder="Contraseña" required>
    <select id="rol">
      <option value="admin">Admin</option>
      <option value="supervisor">Supervisor</option>
      <option value="vendedor">Vendedor</option>
    </select>
    <button type="submit">Registrar</button>
  </form>
  <div id="usuariosList"></div>
  <script src="js/usuarios.js"></script>
</body>
</html>
