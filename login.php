<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Sistema Cotizador</title>
  <!-- Vinculamos el CSS externo -->
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="login-box">
    <h2>Iniciar Sesión</h2>
    <form id="loginForm" method="post">
      <input type="email" name="email" placeholder="Correo" required>
      <input type="password" name="password" placeholder="Contraseña" required>
      <button type="submit">Ingresar</button>
    </form>
  </div>

  <script>
    document.getElementById("loginForm").addEventListener("submit", async (e) => {
      e.preventDefault();

      const formData = new FormData(e.target);

      try {
       
        const res = await fetch("backend/auth/login.php", {
  method: "POST",
  body: formData,
  credentials: "include"   // <-- importante
});


        const data = await res.json();

        if (data.status === "success") {
          window.location.href = "dashboard.php";
        } else {
          alert(data.message);
        }
      } catch (err) {
        alert("Error de conexión con el servidor");
        console.error(err);
      }
    });
  </script>
</body>
</html>
