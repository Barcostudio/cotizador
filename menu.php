<nav id="menu" class="navbar navbar-expand-lg navbar-dark bg-dark py-2">
  <div class="container">
    <!-- Logo en blanco -->
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="https://barcostudio.com/wp-content/uploads/2021/10/logo-barco.svg" 
           alt="Barcostudio Logo" class="logo-barco">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarNav" aria-controls="navbarNav" 
            aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="usuarios.php">Usuarios</a></li>
        <li class="nav-item"><a class="nav-link" href="clientes.php">Clientes</a></li>
        <li class="nav-item"><a class="nav-link" href="proveedores.php">Proveedores</a></li>
        <li class="nav-item"><a class="nav-link" href="inventario.php">Inventario</a></li>
        <li class="nav-item"><a class="nav-link" href="cotizaciones.php">Cotizaciones</a></li>
      </ul>
      <span class="navbar-text ms-3">
        <a class="btn btn-outline-light btn-sm" href="backend/auth/logout.php">Cerrar sesión</a>
      </span>
    </div>
  </div>
</nav>
