<?php require_once("backend/auth/session_guard.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta charset="UTF-8">
  <title>Clientes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include("menu.php"); ?>

  <main class="container mt-4">
    <!-- Encabezado -->
    <div class="mb-4 text-center">
      <h2 class="fw-bold">Gestión de Clientes</h2>
      <p class="text-muted">Administra tu cartera y registra visitas</p>
    </div>

    <!-- Mensajes -->
    <div id="mensajes" class="mb-3"></div>

    <!-- Formulario -->
    <div class="card p-4 shadow-sm mb-4">
      <form id="addClienteForm" class="row g-3">
        <div class="col-md-6">
          <label for="nombre" class="form-label">Nombre</label>
          <input type="text" id="nombre" class="form-control" placeholder="Nombre completo" required>
        </div>
        <div class="col-md-6">
          <label for="email" class="form-label">Correo</label>
          <input type="email" id="email" class="form-control" placeholder="correo@ejemplo.com" required>
        </div>
        <div class="col-md-6">
          <label for="telefono" class="form-label">Teléfono</label>
          <input type="text" id="telefono" class="form-control" placeholder="Ej. 222-123-4567">
        </div>
        <div class="col-md-6">
          <label for="direccion" class="form-label">Dirección / Ubicación</label>
          <input type="text" id="direccion" class="form-control" 
                 placeholder="Ej. Calle 5 #123, Tehuacán o enlace de Google Maps">
        </div>
        <div class="col-12 text-center">
          <button type="submit" class="btn btn-primary">Registrar Cliente</button>
        </div>
      </form>
    </div>

    <!-- Listado -->
    <div class="card p-4 shadow-sm">
      <h5 class="mb-3">Clientes registrados</h5>
      <table class="table table-striped">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th>Dirección</th>
            <th>Fecha Registro</th>
            <th class="text-center">Acciones</th>
          </tr>
        </thead>
        <tbody id="clientesList">
          <tr><td colspan="7" class="text-center text-muted">No hay clientes registrados</td></tr>
        </tbody>
      </table>
    </div>
  </main>

  <!-- Modal Editar -->
  <div class="modal fade" id="modalEditarCliente" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form id="editClienteForm" class="modal-content">
        <div class="modal-header bg-warning">
          <h5 class="modal-title">Editar Cliente</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="editId">
          <div class="mb-3">
            <label for="editNombre" class="form-label">Nombre</label>
            <input type="text" id="editNombre" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="editEmail" class="form-label">Correo</label>
            <input type="email" id="editEmail" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="editTelefono" class="form-label">Teléfono</label>
            <input type="text" id="editTelefono" class="form-control">
          </div>
          <div class="mb-3">
            <label for="editDireccion" class="form-label">Dirección / Ubicación</label>
            <input type="text" id="editDireccion" class="form-control">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Guardar cambios</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Historial -->
  <div class="modal fade" id="modalHistorial" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-info">
          <h5 class="modal-title">Historial de Cotizaciones</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div id="historialContent"></div>
          <div id="historialMensaje" class="text-muted"></div>
        </div>
      </div>
    </div>
  </div>

  <?php include("footer.php"); ?>
  <script src="js/clientes.js"></script>
</body>
</html>
