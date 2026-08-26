<?php require_once("backend/auth/session_guard.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Sistema de Gestión</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h1>Bienvenido al Sistema</h1>
  <nav>
    <a href="login.html">Login</a> |
    <a href="dashboard.html">Dashboard</a> |
    <a href="usuarios.html">Usuarios</a> |
    <a href="clientes.html">Clientes</a> |
    <a href="proveedores.html">Proveedores</a> |
    <a href="inventario.html">Inventario</a> |
    <a href="cotizaciones.html">Cotizaciones</a>
  </nav>
  <script>
document.addEventListener("DOMContentLoaded", async () => {
  try {
    const res = await fetch("backend/auth/session.php");
    const data = await res.json();

    if (data.status === "success") {
      // Sesión activa mostrar contenido
      console.log("Sesión activa:", data.user_email);
      document.getElementById("menu").style.display = "block";
    } else {
      // No hay sesión redirigir a login
      window.location.href = "login.php";
    }
  } catch (err) {
    console.error("Error verificando sesión:", err);
    alert("Error de conexión con el servidor.");
    window.location.href = "login.php";
  }
});
</script>
</body>
</html>
