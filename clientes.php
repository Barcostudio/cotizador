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

    <!-- Mensajes (se reemplaza por toasts) -->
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
          <label for="telefono" class="form-label">Ubicación</label>
          <div class="input-group">
            <input type="text" id="direccion" class="form-control" placeholder="Dirección o enlace de Google Maps">
            <button type="button" class="btn btn-outline-secondary" onclick="obtenerUbicacion()">Usar ubicación actual</button>
          </div>
        </div>

        <div class="col-12 text-center">
          <button type="submit" class="btn btn-primary">Registrar Cliente</button>
        </div>
      </form>
    </div>

    <!-- Listado -->
    <div class="card p-4 shadow-sm">
      <h5 class="mb-3">Clientes registrados</h5>
      <input type="text" id="buscarCliente" class="form-control mb-3" placeholder="Buscar por nombre, correo o teléfono">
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
          <!-- Aquí el JS reemplaza esta fila inicial -->
          <tr><td colspan="7" class="text-center text-muted">No hay clientes registrados</td></tr>
        </tbody>
      </table>
    </div>
  </main>

  <!-- Modal Editar Cliente -->
  <div class="modal fade" id="modalEditarCliente" tabindex="-1" aria-labelledby="modalEditarClienteLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content shadow">
        <div class="modal-header bg-warning">
          <h5 class="modal-title" id="modalEditarClienteLabel">Editar Cliente</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <form id="editClienteForm" class="row g-3">
            <input type="hidden" id="editId">

            <div class="col-md-6">
              <label for="editNombre" class="form-label">Nombre</label>
              <input type="text" class="form-control" id="editNombre" required>
            </div>

            <div class="col-md-6">
              <label for="editEmail" class="form-label">Correo</label>
              <input type="email" class="form-control" id="editEmail" required>
            </div>

            <div class="col-md-6">
              <label for="editTelefono" class="form-label">Teléfono</label>
              <input type="text" class="form-control" id="editTelefono">
            </div>

            <div class="col-md-6">
              <label for="editDireccion" class="form-label">Dirección / Ubicación</label>
              <input type="text" class="form-control" id="editDireccion">
            </div>

            <div class="col-md-12 text-end">
              <button type="submit" class="btn btn-success">Guardar cambios</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Historial -->
  <div class="modal fade" id="modalHistorial" tabindex="-1" aria-labelledby="modalHistorialLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content shadow">
        <div class="modal-header bg-info">
          <h5 class="modal-title" id="modalHistorialLabel">Historial de Cotizaciones</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <!-- Mensaje de estado -->
          <div id="historialMensaje" class="alert alert-info d-none"></div>
          <!-- Contenido dinámico -->
          <div id="historialContent"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Contenedor de Toasts -->
  <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1055">
    <div id="toastContainer"></div>
  </div>

  <?php include("footer.php"); ?>
  <!-- Bootstrap JS necesario para modales -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/clientes.js"></script>
</body>
</html>
