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

  <div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="mb-0">Gestión de Proveedores</h2>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAgregarProveedor">
        <i class="bi bi-plus-circle"></i> Agregar Proveedor
      </button>
    </div>

    <!-- Tabla de proveedores -->
    <div class="card shadow-sm">
      <div class="card-header bg-dark text-white">
        Proveedores registrados
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Contacto</th>
              <th>Teléfono</th>
              <th>Email</th>
              <th>Dirección</th>
              <th>API URL</th>
              <th>Estado</th>
              <th class="text-center">Acciones</th>
            </tr>
          </thead>
          <tbody id="proveedoresList">
            <!-- Se llena dinámicamente con JS -->
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Modal: Agregar proveedor -->
  <div class="modal fade" id="modalAgregarProveedor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <form id="addProveedorForm" class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Agregar Proveedor</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre" required>
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" id="contacto" name="contacto" placeholder="Contacto">
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" id="telefono" name="telefono" placeholder="Teléfono">
            </div>
            <div class="col-md-6">
              <input type="email" class="form-control" id="email" name="email" placeholder="Correo">
            </div>
            <div class="col-12">
              <textarea class="form-control" id="direccion" name="direccion" placeholder="Dirección"></textarea>
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" id="api_url" name="api_url" placeholder="API URL">
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" id="api_key" name="api_key" placeholder="API Key">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Guardar</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal: Editar proveedor -->
  <div class="modal fade" id="modalEditarProveedor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <form id="editProveedorForm" class="modal-content">
        <div class="modal-header bg-warning">
          <h5 class="modal-title">Editar Proveedor</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="editId" name="id">
          <div class="row g-3">
            <div class="col-md-6">
              <input type="text" class="form-control" id="editNombre" name="nombre" placeholder="Nombre" required>
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" id="editContacto" name="contacto" placeholder="Contacto">
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" id="editTelefono" name="telefono" placeholder="Teléfono">
            </div>
            <div class="col-md-6">
              <input type="email" class="form-control" id="editEmail" name="email" placeholder="Correo">
            </div>
            <div class="col-12">
              <textarea class="form-control" id="editDireccion" name="direccion" placeholder="Dirección"></textarea>
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" id="editApiUrl" name="api_url" placeholder="API URL">
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" id="editApiKey" name="api_key" placeholder="API Key">
            </div>
            <div class="col-md-6">
              <select class="form-select" id="editActivo" name="activo">
                <option value="1">Activo</option>
                <option value="0">Inactivo</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Actualizar</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Contenedor de toasts -->
  <div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>

  <?php include("footer.php"); ?>
  <script src="js/proveedores.js"></script>
</body>
</html>
