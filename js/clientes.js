// Utilidad para mostrar mensajes como Toasts
function mostrarMensaje(msg, tipo = "info") {
  const toastContainer = document.getElementById("toastContainer");
  if (!toastContainer) return;

  const toastEl = document.createElement("div");
  toastEl.className = `toast align-items-center text-bg-${tipo} border-0 show mb-2`;
  toastEl.role = "alert";
  toastEl.innerHTML = `
    <div class="d-flex">
      <div class="toast-body">${msg}</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  `;
  toastContainer.appendChild(toastEl);

  setTimeout(() => toastEl.remove(), 4000);
}

document.addEventListener("DOMContentLoaded", () => {
  const addForm = document.getElementById("addClienteForm");
  const editForm = document.getElementById("editClienteForm");

  // Registrar cliente
if (addForm) {
  addForm.addEventListener("submit", async e => {
    e.preventDefault();
    const nombre = document.getElementById("nombre").value.trim();
    const email = document.getElementById("email").value.trim();
    const telefono = document.getElementById("telefono").value.trim();
    const direccion = document.getElementById("direccion").value.trim();

    if (!nombre || !email) {
      mostrarMensaje("Nombre y correo son obligatorios", "warning");
      return;
    }

    // ✅ Validar teléfono: debe tener 10 dígitos si se ingresa
    if (telefono && !/^\d{10}$/.test(telefono)) {
      mostrarMensaje("El teléfono debe tener exactamente 10 dígitos", "warning");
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
        addForm.reset();
        cargarClientes();
      }
    } catch (err) {
      console.error("Error al registrar cliente:", err);
      mostrarMensaje("Error de conexión con el servidor.", "danger");
    }
  });
}

// Editar cliente
if (editForm) {
  editForm.addEventListener("submit", async e => {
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

    // ✅ Validar teléfono: debe tener 10 dígitos si se ingresa
    if (telefono && !/^\d{10}$/.test(telefono)) {
      mostrarMensaje("El teléfono debe tener exactamente 10 dígitos", "warning");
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


  // Cargar clientes al inicio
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
  <div class="d-flex justify-content-center gap-2">
    <button class="btn btn-sm btn-warning" onclick="abrirModalEditar(${c.id}, '${c.nombre}', '${c.email}', '${c.telefono}', '${c.direccion}')">Editar</button>
    <button class="btn btn-sm btn-info" onclick="verHistorial(${c.id})">Historial</button>
      <button class="btn btn-sm btn-danger" onclick="eliminarCliente(${c.id})">Eliminar</button>
</div>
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
      document.getElementById("historialMensaje").classList.add("d-none");
    }
  } catch (err) {
    console.error("Error al eliminar cliente:", err);
    mostrarMensaje("Error de conexión con el servidor.", "danger");
  }
}

// Ver historial
async function verHistorial(clienteId) {
  try {
    const res = await fetch("backend/clientes/historial.php?cliente_id=" + clienteId, { credentials: "include" });
    if (!res.ok) throw new Error("HTTP " + res.status);
    const data = await res.json();

    const msgEl = document.getElementById("historialMensaje");
    const contentEl = document.getElementById("historialContent");

    if (data.status === "success") {
      if (data.cotizaciones.length === 0) {
        msgEl.classList.remove("d-none");
        msgEl.innerText = data.message || "El cliente no tiene cotizaciones registradas";
        contentEl.innerHTML = "";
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
        contentEl.innerHTML = html;
        msgEl.classList.add("d-none");
        msgEl.innerText = "";
      }
      new bootstrap.Modal(document.getElementById("modalHistorial")).show();
    } else {
      mostrarMensaje(data.message, "danger");
    }
  } catch (err) {
    console.error("Error al cargar historial:", err);
    mostrarMensaje("Error al cargar historial: " + err.message, "danger");
  }
}
document.getElementById("buscarCliente").addEventListener("input", e => {
  const filtro = e.target.value.toLowerCase();
  document.querySelectorAll("#clientesList tr").forEach(row => {
    const texto = row.innerText.toLowerCase();
    row.style.display = texto.includes(filtro) ? "" : "none";
  });
});
function obtenerUbicacion() {
  if (!navigator.geolocation) {
    mostrarMensaje("La geolocalización no está soportada", "warning");
    return;
  }
  navigator.geolocation.getCurrentPosition(pos => {
    const lat = pos.coords.latitude;
    const lon = pos.coords.longitude;
    const enlace = `https://www.google.com/maps?q=${lat},${lon}`;
    document.getElementById("direccion").value = enlace;
    mostrarMensaje("Ubicación detectada y agregada", "success");
  }, err => {
    mostrarMensaje("No se pudo obtener la ubicación", "danger");
  });
}
