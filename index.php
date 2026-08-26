<?php require_once("backend/auth/session_guard.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistema de Gestión</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
  
  <?php include("menu.php"); ?>

  <div class="container mt-4">
    <h1>Bienvenido al Sistema</h1>
    <p><strong>Usuario:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
    <p><strong>Rol:</strong> <?php echo htmlspecialchars($_SESSION['rol']); ?></p>
  </div>

</body>
</html>
