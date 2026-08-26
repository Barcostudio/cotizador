<?php require_once("backend/auth/session_guard.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Usuarios</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
  
<?php include("menu.php"); ?>
<div class="container mt-4">
  <h2 class="mb-4 text-center">Gestión de Usuarios</h2>

  <!-- Formulario de registro -->
  <div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
      Registrar nuevo usuario
    </div>
    <div class="card-body">
      <form id="addUserForm" class="row g-3">
        <div class="col-md-4">
          <label for="nombre" class="form-label">Nombre</label>
          <input type="text" class="form-control" id="nombre" required>
        </div>
        <div class="col-md-4">
          <label for="email" class="form-label">Correo</label>
          <input type="email" class="form-control" id="email" required>
        </div>
        <div class="col-md-4">
          <label for="password" class="form-label">Contraseña</label>
          <input type="password" class="form-control" id="password" required>
        </div>
        <div class="col-md-3">
          <label for="rol" class="form-label">Rol</label>
          <select class="form-select" id="rol">
            <option value="admin">Admin</option>
            <option value="usuario">Usuario</option>
          </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
          <button type="submit" class="btn btn-success w-100">Registrar</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Lista de usuarios -->
  <div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
      Usuarios registrados
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Correo</th>
              <th>Rol</th>
              <th class="text-center">Acciones</th>
            </tr>
          </thead>
          <tbody id="usuariosList">
            <!-- Aquí se cargan los usuarios vía JS -->
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Editar Usuario -->
<div class="modal fade" id="modalEditar" tabindex="-1" aria-labelledby="modalEditarLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content shadow">
      <div class="modal-header bg-warning">
        <h5 class="modal-title" id="modalEditarLabel">Editar Usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form id="editUserForm" class="row g-3">
          <input type="hidden" id="editId">

          <div class="col-md-6">
            <label for="editNombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="editNombre" required>
          </div>

          <div class="col-md-6">
            <label for="editEmail" class="form-label">Correo</label>
            <input type="email" class="form-control" id="editEmail" required>
          </div>

          <div class="col-md-4">
            <label for="editRol" class="form-label">Rol</label>
            <select class="form-select" id="editRol">
              <option value="admin">Admin</option>
              <option value="usuario">Usuario</option>
            </select>
          </div>

          <div class="col-md-12 text-end">
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- Contenedor de Toasts -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1055">
  <div id="toastContainer"></div>
</div>
<?php include("footer.php"); ?>
<script src="js/usuarios.js"></script>
</body>
</html>
