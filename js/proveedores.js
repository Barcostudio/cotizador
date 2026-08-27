// Mostrar toast de mensajes
function mostrarToast(mensaje, tipo = "info") {
  const toastContainer = document.getElementById("toastContainer");
  const toast = document.createElement("div");
  toast.className = `toast align-items-center text-bg-${tipo} border-0 show mb-2`;
  toast.role = "alert";
  toast.innerHTML = `
    <div class="d-flex">
      <div class="toast-body">${mensaje}</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  `;
  toastContainer.appendChild(toast);
  setTimeout(() => toast.remove(), 4000);
}

// Cargar proveedores
async function cargarProveedores() {
  try {
    const res = await fetch("backend/proveedores/list.php");
    const data = await res.json();

    if (data.status === "success") {
      let html = "";
      data.proveedores.forEach(p => {
        html += `
          <tr>
            <td>${p.id}</td>
            <td>${p.nombre}</td>
            <td>${p.contacto || ""}</td>
            <td>${p.telefono || ""}</td>
            <td>${p.email || ""}</td>
            <td>${p.direccion || ""}</td>
            <td>${p.api_url || ""}</td>
            <td>
              ${p.activo == 1 
                ? '<span class="badge bg-success">Activo</span>' 
                : '<span class="badge bg-secondary">Inactivo</span>'}
            </td>
            <td class="text-center">
              <div class="d-flex justify-content-center gap-2">
                <button class="btn btn-sm btn-warning"
                  onclick="abrirModalEditarProveedor(${p.id}, '${p.nombre}', '${p.contacto || ""}', '${p.telefono || ""}', '${p.email || ""}', '${p.direccion || ""}', '${p.api_url || ""}', ${p.activo})">
                  <i class="bi bi-pencil-square"></i> Editar
                </button>
                <button class="btn btn-sm btn-danger" onclick="eliminarProveedor(${p.id}, '${p.nombre}')">
                  <i class="bi bi-trash"></i> Eliminar
                </button>
              </div>
            </td>
          </tr>
        `;
      });
      document.getElementById("proveedoresList").innerHTML = html;
    } else {
      mostrarToast(data.message, "danger");
    }
  } catch (err) {
    console.error(err);
    mostrarToast("Error al cargar proveedores", "danger");
  }
}

// Validación común de teléfono y correo
function validarTelefonoCorreo(formData) {
  const telefono = formData.get("telefono")?.trim();
  const email = formData.get("email")?.trim();

  if (telefono && !/^\d{10}$/.test(telefono)) {
    mostrarToast("El teléfono debe tener exactamente 10 dígitos", "danger");
    return false;
  }

  if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    mostrarToast("El correo no tiene un formato válido", "danger");
    return false;
  }

  return true;
}

// Alta de proveedor
document.getElementById("addProveedorForm").addEventListener("submit", async e => {
  e.preventDefault();
  const formData = new FormData(e.target);

  if (!validarTelefonoCorreo(formData)) return;

  try {
    const res = await fetch("backend/proveedores/add.php", {
      method: "POST",
      body: formData
    });
    const data = await res.json();
    mostrarToast(data.message, data.status === "success" ? "success" : "danger");
    if (data.status === "success") {
      e.target.reset();
      const modal = bootstrap.Modal.getInstance(document.getElementById("modalAgregarProveedor"));
      modal.hide();
      cargarProveedores();
    }
  } catch (err) {
    console.error(err);
    mostrarToast("Error de conexión", "danger");
  }
});

// Abrir modal de edición
function abrirModalEditarProveedor(id, nombre, contacto, telefono, email, direccion, api_url, activo) {
  document.getElementById("editId").value = id;
  document.getElementById("editNombre").value = nombre;
  document.getElementById("editContacto").value = contacto;
  document.getElementById("editTelefono").value = telefono;
  document.getElementById("editEmail").value = email;
  document.getElementById("editDireccion").value = direccion;
  document.getElementById("editApiUrl").value = api_url;
  document.getElementById("editApiKey").value = ""; // no se muestra por seguridad
  document.getElementById("editActivo").value = activo;

  const modal = new bootstrap.Modal(document.getElementById("modalEditarProveedor"));
  modal.show();
}

// Update de proveedor
document.getElementById("editProveedorForm").addEventListener("submit", async e => {
  e.preventDefault();
  const formData = new FormData(e.target);

  if (!validarTelefonoCorreo(formData)) return;

  try {
    const res = await fetch("backend/proveedores/update.php", {
      method: "POST",
      body: formData
    });
    const data = await res.json();
    mostrarToast(data.message, data.status === "success" ? "success" : "danger");
    if (data.status === "success") {
      const modal = bootstrap.Modal.getInstance(document.getElementById("modalEditarProveedor"));
      modal.hide();
      cargarProveedores();
    }
  } catch (err) {
    console.error(err);
    mostrarToast("Error de conexión", "danger");
  }
});

// Eliminar proveedor (baja lógica)
async function eliminarProveedor(id, nombre) {
  if (!confirm(`¿Seguro que deseas desactivar al proveedor "${nombre}"?`)) return;

  try {
    const res = await fetch("backend/proveedores/delete.php", {
      method: "POST",
      body: new URLSearchParams({ id })
    });
    const data = await res.json();
    mostrarToast(data.message, data.status === "success" ? "success" : "danger");
    if (data.status === "success") {
      cargarProveedores();
    }
  } catch (err) {
    console.error(err);
    mostrarToast("Error de conexión", "danger");
  }
}

// Inicializar
document.addEventListener("DOMContentLoaded", cargarProveedores);
