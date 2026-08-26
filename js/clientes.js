// Utilidad para mostrar mensajes en la interfaz
function mostrarMensaje(msg, tipo = "info") {
  const contenedor = document.getElementById("mensajes");
  if (!contenedor) return;
  contenedor.innerHTML = `<div class="alert alert-${tipo}">${msg}</div>`;
  setTimeout(() => contenedor.innerHTML = "", 4000);
}

// Registrar cliente
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("addClienteForm");
  if (form) {
    form.addEventListener("submit", async function (e) {
      e.preventDefault();
      const nombre = document.getElementById("nombre").value.trim();
      const email = document.getElementById("email").value.trim();
      const telefono = document.getElementById("telefono").value.trim();
      const direccion = document.getElementById("direccion").value.trim();

      if (!nombre || !email) {
        mostrarMensaje("Nombre y correo son obligatorios", "warning");
        return;
      }

      try {
        const res = await fetch("backend/clientes/add.php", {
          method: "POST",
          credentials: "include",
          body: new URLSearchParams({ nombre, email, telefono, direccion })
        });
        const data = await res.json();
        mostrarMensaje(data.message, data.status === "success" ? "success" : "danger");
        if (data.status === "success") {
          form.reset();
          cargarClientes();
        }
      } catch (err) {
        console.error("Error al registrar cliente:", err);
        mostrarMensaje("Error de conexión con el servidor.", "danger");
      }
    });
  }

  cargarClientes();
});

// Listar clientes
async function cargarClientes() {
  try {
    const res = await fetch("backend/clientes/list.php", { credentials: "include" });
    const data = await res.json();

    let html = "";
    if (data.status === "success" && data.clientes.length > 0) {
      data.clientes.forEach(c => {
        html += `
          <tr>
            <td>${c.id}</td>
            <td>${c.nombre}</td>
            <td>${c.email}</td>
            <td>${c.telefono}</td>
            <td>${c.direccion.startsWith("http") ? `<a href="${c.direccion}" target="_blank">Ver ubicación</a>` : c.direccion}</td>
            <td>${c.fecha_registro}</td>
            <td class="text-center">
              <button class="btn btn-sm btn-warning" onclick="abrirModalEditar(${c.id}, '${c.nombre}', '${c.email}', '${c.telefono}', '${c.direccion}')">Editar</button>
              <button class="btn btn-sm btn-danger" onclick="eliminarCliente(${c.id})">Eliminar</button>
              <button class="btn btn-sm btn-info" onclick="verHistorial(${c.id})">Historial</button>
            </td>
          </tr>`;
      });
    } else {
      html = `<tr><td colspan="7" class="text-center text-muted">${data.message || "No hay clientes registrados"}</td></tr>`;
    }
    document.getElementById("clientesList").innerHTML = html;
  } catch (err) {
    console.error("Error al cargar clientes:", err);
    mostrarMensaje("Error de conexión con el servidor.", "danger");
  }
}

// Abrir modal de edición
function abrirModalEditar(id, nombre, email, telefono, direccion) {
  document.getElementById("editId").value = id;
  document.getElementById("editNombre").value = nombre;
  document.getElementById("editEmail").value = email;
  document.getElementById("editTelefono").value = telefono;
  document.getElementById("editDireccion").value = direccion;
  new bootstrap.Modal(document.getElementById("modalEditarCliente")).show();
}

// Guardar cambios desde modal
document.addEventListener("DOMContentLoaded", () => {
  const editForm = document.getElementById("editClienteForm");
  if (editForm) {
    editForm.addEventListener("submit", async function (e) {
      e.preventDefault();
      const id = document.getElementById("editId").value;
      const nombre = document.getElementById("editNombre").value.trim();
      const email = document.getElementById("editEmail").value.trim();
      const telefono = document.getElementById("editTelefono").value.trim();
      const direccion = document.getElementById("editDireccion").value.trim();

      if (!nombre || !email) {
        mostrarMensaje("Nombre y correo son obligatorios", "warning");
        return;
      }

      try {
        const res = await fetch("backend/clientes/update.php", {
          method: "POST",
          credentials: "include",
          body: new URLSearchParams({ id, nombre, email, telefono, direccion })
        });
        const data = await res.json();
        mostrarMensaje(data.message, data.status === "success" ? "success" : "danger");
        if (data.status === "success") {
          const modal = bootstrap.Modal.getInstance(document.getElementById("modalEditarCliente"));
          modal.hide();
          cargarClientes();
        }
      } catch (err) {
        console.error("Error al actualizar cliente:", err);
        mostrarMensaje("Error de conexión con el servidor.", "danger");
      }
    });
  }
});

// Eliminar cliente
async function eliminarCliente(id) {
  if (!confirm("¿Seguro que deseas eliminar este cliente?")) return;
  try {
    const res = await fetch("backend/clientes/delete.php", {
      method: "POST",
      credentials: "include",
      body: new URLSearchParams({ id })
    });
    const data = await res.json();
    mostrarMensaje(data.message, data.status === "success" ? "success" : "danger");
    if (data.status === "success") {
      cargarClientes();
      document.getElementById("historialContent").innerHTML = "";
      document.getElementById("historialMensaje").innerText = "";
    }
  } catch (err) {
    console.error("Error al eliminar cliente:", err);
    mostrarMensaje("Error de conexión con el servidor.", "danger");
  }
}

// Ver historial de cotizaciones
async function verHistorial(clienteId) {
  try {
    const res = await fetch("backend/clientes/historial.php?cliente_id=" + clienteId, { credentials: "include" });
    const data = await res.json();

    if (data.status === "success") {
      if (data.cotizaciones.length === 0) {
        document.getElementById("historialMensaje").innerText = data.message || "El cliente no tiene cotizaciones registradas";
        document.getElementById("historialContent").innerHTML = "";
      } else {
        let html = "<table class='table table-bordered'><thead><tr><th>Folio</th><th>Subtotal</th><th>IVA</th><th>Total</th><th>Fecha</th><th>Estatus</th></tr></thead><tbody>";
        data.cotizaciones.forEach(c => {
          html += `<tr>
                    <td>${c.folio}</td>
                    <td>${c.subtotal}</td>
                    <td>${c.iva}</td>
                    <td>${c.total}</td>
                    <td>${c.fecha}</td>
                    <td>${c.estatus}</td>
                  </tr>`;
        });
        html += "</tbody></table>";
        document.getElementById("historialContent").innerHTML = html;
        document.getElementById("historialMensaje").innerText = "";
      }
      new bootstrap.Modal(document.getElementById("modalHistorial")).show();
    } else {
      mostrarMensaje(data.message, "danger");
    }
  } catch (err) {
    console.error("Error al cargar historial:", err);
    mostrarMensaje("Error de conexión con el servidor.", "danger");
  }
}
