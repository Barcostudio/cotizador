<?php require_once("backend/auth/session_guard.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h2>Panel de Control</h2>
  <div id="cotizaciones"></div>
  <div id="bajoStock"></div>
  <div id="clientes"></div>
  <div id="auditoria"></div>
  <button id="logoutBtn">Cerrar sesión</button>
<script>
document.getElementById("logoutBtn").addEventListener("click", async () => {
  try {
    const res = await fetch("backend/auth/logout.php", {
      method: "POST",
      credentials: "include"   // importante para enviar cookies
    });
    const data = await res.json();

    if (data.status === "success") {
      window.location.href = "login.php"; // redirige al login
    } else {
      alert("Error al cerrar sesión");
    }
  } catch (err) {
    alert("Error de conexión con el servidor");
    console.error(err);
  }
});
</script>

  <script src="js/dashboard.js"></script>
</body>
</html>
