// Script para gestión de usuarios
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("addUserForm");
  const editForm = document.getElementById("editUserForm");

  // Cargar roles dinámicamente
  cargarRoles();

  // Registrar usuario
  if (form) {
    form.addEventListener("submit", async function (e) {
      e.preventDefault();

      const nombre = document.getElementById("nombre").value.trim();
      const email = document.getElementById("email").value.trim();
      const password = document.getElementById("password").value.trim();
      const rol_id = document.getElementById("rol").value;

      try {
        const res = await fetch("backend/usuarios/add.php", {
          method: "POST",
          body: new URLSearchParams({ nombre, email, password, rol_id })
        });

        const data = await res.json();
        mostrarToast(data.message, data.status === "success" ? "success" : "error");

        if (data.status === "success") {
          form.reset();
          cargarUsuarios();
        }
      } catch (err) {
        console.error("Error al registrar usuario:", err);
        mostrarToast("Error de conexión con el servidor.", "error");
      }
    });
  }

  // Editar usuario
  if (editForm) {
    editForm.addEventListener("submit", async function (e) {
      e.preventDefault();

      const id = document.getElementById("editId").value;
      const nombre = document.getElementById("editNombre").value.trim();
      const email = document.getElementById("editEmail").value.trim();
      const rol_id = document.getElementById("editRol").value;

      try {
        const res = await fetch("backend/usuarios/update.php", {
          method: "POST",
          body: new URLSearchParams({ id, nombre, email, rol_id })
        });

        const data = await res.json();
        mostrarToast(data.message, data.status === "success" ? "success" : "error");

        if (data.status === "success") {
          const modal = bootstrap.Modal.getInstance(document.getElementById("modalEditar"));
          modal.hide();
          cargarUsuarios();
        }
        // ❌ Si es error, no se cierra el modal, se mantiene abierto para corregir
      } catch (err) {
        console.error("Error al actualizar usuario:", err);
        mostrarToast("Error de conexión con el servidor.", "error");
      }
    });
  }

  cargarUsuarios();
});

// Función para cargar roles desde la BD
async function cargarRoles() {
  try {
    const res = await fetch("backend/usuarios/roles.php");
    const data = await res.json();

    if (data.status === "success") {
      const rolSelect = document.getElementById("rol");
      const editRolSelect = document.getElementById("editRol");

      rolSelect.innerHTML = "";
      editRolSelect.innerHTML = "";

      data.roles.forEach(r => {
        rolSelect.innerHTML += `<option value="${r.id}">${r.nombre}</option>`;
        editRolSelect.innerHTML += `<option value="${r.id}">${r.nombre}</option>`;
      });
    }
  } catch (err) {
    console.error("Error al cargar roles:", err);
    mostrarToast("Error al cargar roles.", "error");
  }
}

// Función global para listar usuarios
async function cargarUsuarios() {
  try {
    const res = await fetch("backend/usuarios/list.php");
    const data = await res.json();

    if (data.status === "success") {
      let html = "";
      data.usuarios.forEach(u => {
        html += `
          <tr>
            <td>${u.id}</td>
            <td>${u.nombre}</td>
            <td>${u.email}</td>
            <td>${u.rol}</td>
            <td class="text-center">
              <div class="d-flex justify-content-center gap-2">
                <button class="btn btn-sm btn-warning" 
                        onclick="abrirModalEditar(${u.id}, '${u.nombre}', '${u.email}', '${u.rol}')">
                  Editar
                </button>
                <button class="btn btn-sm btn-danger" onclick="confirmarEliminar(${u.id}, '${u.nombre}')">
                  Eliminar
                </button>
              </div>
            </td>
          </tr>
        `;
      });
      document.getElementById("usuariosList").innerHTML = html;
    }
  } catch (err) {
    console.error("Error al cargar usuarios:", err);
    mostrarToast("Error al cargar usuarios.", "error");
  }
}

// Abrir modal de edición
function abrirModalEditar(id, nombre, email, rolNombre) {
  document.getElementById("editId").value = id;
  document.getElementById("editNombre").value = nombre;
  document.getElementById("editEmail").value = email;

  // Seleccionar el rol correcto en el select
  const editRolSelect = document.getElementById("editRol");
  for (let option of editRolSelect.options) {
    if (option.text === rolNombre) {
      option.selected = true;
      break;
    }
  }

  const modal = new bootstrap.Modal(document.getElementById("modalEditar"));
  modal.show();
}

// Confirmación antes de eliminar
function confirmarEliminar(id, nombre) {
  if (confirm(`¿Seguro que deseas eliminar al usuario "${nombre}"?`)) {
    eliminarUsuario(id);
  }
}

// Eliminar usuario
async function eliminarUsuario(id) {
  try {
    const res = await fetch("backend/usuarios/delete.php", {
      method: "POST",
      body: new URLSearchParams({ id })
    });
    const data = await res.json();
    mostrarToast(data.message, data.status === "success" ? "success" : "error");
    cargarUsuarios();
  } catch (err) {
    console.error("Error al eliminar usuario:", err);
    mostrarToast("Error de conexión con el servidor.", "error");
  }
}

// Función para mostrar toasts
function mostrarToast(mensaje, tipo = "info") {
  const toastContainer = document.getElementById("toastContainer");

  const colores = {
    success: "bg-success text-white",
    error: "bg-danger text-white",
    info: "bg-primary text-white",
    warning: "bg-warning text-dark"
  };

  const toast = document.createElement("div");
  toast.className = `toast align-items-center ${colores[tipo]} border-0`;
  toast.role = "alert";
  toast.ariaLive = "assertive";
  toast.ariaAtomic = "true";
  toast.innerHTML = `
    <div class="d-flex">
      <div class="toast-body">${mensaje}</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  `;

  toastContainer.appendChild(toast);

  const bsToast = new bootstrap.Toast(toast, { delay: 3000 });
  bsToast.show();

  toast.addEventListener("hidden.bs.toast", () => toast.remove());
}
