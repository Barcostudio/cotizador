<?php require_once("backend/auth/session_guard.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cotizador Videovigilancia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  
  <?php include("menu.php"); ?>

  <main>
    <!-- Hero Section -->
    <div class="hero py-4 text-center bg-dark text-white">
      <h1 class="fw-bold">Cotizador de Videovigilancia</h1>
      <p class="lead text-primary">Administra clientes, controla inventario y genera cotizaciones profesionales</p>
    </div>

    <!-- Usuario logueado en grid -->
    <div class="container mt-3">
      <div class="card p-3 shadow-sm">
        <div class="row">
          <div class="col-md-6 d-flex align-items-center">
            <i class="fa-solid fa-user-circle fa-2x text-primary me-2"></i>
            <small class="fw-bold"><?php echo htmlspecialchars($_SESSION['email']); ?></small>
          </div>
          <div class="col-md-6 d-flex align-items-center">
            <i class="fa-solid fa-id-badge fa-2x text-secondary me-2"></i>
            <small class="text-muted">Rol: <?php echo htmlspecialchars($_SESSION['rol']); ?></small>
          </div>
        </div>
      </div>
    </div>

    <!-- Dashboard modular -->
    <div class="container mt-4">
      <div class="row g-4">
        <div class="col-md-3">
          <div class="card text-center p-4 h-100">
            <i class="fa-solid fa-users fa-4x text-primary mb-3"></i>
            <h5>Usuarios</h5>
            <p class="text-muted">Gestiona cuentas y roles</p>
            <a href="usuarios.php" class="btn btn-primary btn-sm">Entrar</a>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-center p-4 h-100">
            <i class="fa-solid fa-address-book fa-4x text-success mb-3"></i>
            <h5>Clientes</h5>
            <p class="text-muted">Administra tu cartera de clientes</p>
            <a href="clientes.php" class="btn btn-success btn-sm">Entrar</a>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-center p-4 h-100">
            <i class="fa-solid fa-boxes-stacked fa-4x text-warning mb-3"></i>
            <h5>Inventario</h5>
            <p class="text-muted">Control de cámaras y equipos</p>
            <a href="inventario.php" class="btn btn-warning btn-sm text-white">Entrar</a>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-center p-4 h-100">
            <i class="fa-solid fa-file-invoice-dollar fa-4x text-dark mb-3"></i>
            <h5>Cotizaciones</h5>
            <p class="text-muted">Genera propuestas profesionales</p>
            <a href="cotizaciones.php" class="btn btn-dark btn-sm">Entrar</a>
          </div>
        </div>
      </div>
    </div>
  </main>
  <?php include("footer.php"); ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
