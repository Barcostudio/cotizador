// Script para gestión de clientes
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("addClienteForm");

  if (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();

      const nombre = document.getElementById("nombre").value.trim();
      const email = document.getElementById("email").value.trim();
      const telefono = document.getElementById("telefono").value.trim();
      const direccion = document.getElementById("direccion").value.trim();

      async function registrarCliente() {
        try {
          const res = await fetch("backend/clientes/add.php", {
            method: "POST",
            credentials: "include",
            body: new URLSearchParams({ nombre, email, telefono, direccion })
          });

          const data = await res.json();
          alert(data.message);

          if (data.status === "success") {
            form.reset(); // limpia el formulario
            cargarClientes();
          }
        } catch (err) {
          console.error("Error al registrar cliente:", err);
          alert("Error de conexión con el servidor.");
        }
      }

      registrarCliente();
    });
  }

  // Listar clientes
  async function cargarClientes() {
    try {
      const res = await fetch("backend/clientes/list.php", { credentials: "include" });
      const data = await res.json();

      if (data.status === "success") {
        let html = "";
        data.clientes.forEach(function (c) {
          html += `
            <tr>
              <td>${c.id}</td>
              <td>${c.nombre}</td>
              <td>${c.email}</td>
              <td>${c.telefono}</td>
              <td>${c.direccion.startsWith("http") ? 
                    `<a href="${c.direccion}" target="_blank">Ver ubicación</a>` : c.direccion}</td>
              <td>${c.fecha_registro}</td>
              <td class="text-center">
                <button class="btn btn-sm btn-warning" 
                        onclick="abrirModalEditar(${c.id}, '${c.nombre}', '${c.email}', '${c.telefono}', '${c.direccion}')">
                  Editar
                </button>
                <button class="btn btn-sm btn-danger" onclick="eliminarCliente(${c.id})">
                  Eliminar
                </button>
                <button class="btn btn-sm btn-info" onclick="verHistorial(${c.id})">
                  Historial
                </button>
              </td>
            </tr>
          `;
        });
        document.getElementById("clientesList").innerHTML = html;
      }
    } catch (err) {
      console.error("Error al cargar clientes:", err);
      alert("Error de conexión con el servidor.");
    }
  }

  cargarClientes();
});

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

      try {
        const res = await fetch("backend/clientes/update.php", {
          method: "POST",
          credentials: "include",
          body: new URLSearchParams({ id, nombre, email, telefono, direccion })
        });

        const data = await res.json();
        alert(data.message);

        if (data.status === "success") {
          const modal = bootstrap.Modal.getInstance(document.getElementById("modalEditarCliente"));
          modal.hide();
          cargarClientes();
        }
      } catch (err) {
        console.error("Error al actualizar cliente:", err);
        alert("Error de conexión con el servidor.");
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
    alert(data.message);
    if (data.status === "success") {
      cargarClientes(); // refresca la tabla
      document.getElementById("historialContent").innerHTML = ""; // limpia historial
    }
  } catch (err) {
    console.error("Error al eliminar cliente:", err);
    alert("Error de conexión con el servidor.");
  }
}

// Ver historial de cotizaciones
async function verHistorial(clienteId) {
  try {
    const res = await fetch("backend/clientes/historial.php?cliente_id=" + clienteId, { credentials: "include" });
    const data = await res.json();

    if (data.status === "success") {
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
      new bootstrap.Modal(document.getElementById("modalHistorial")).show();
    } else {
      alert(data.message);
    }
  } catch (err) {
    console.error("Error al cargar historial:", err);
    alert("Error de conexión con el servidor.");
  }
}
