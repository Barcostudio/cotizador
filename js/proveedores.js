// Script para gestión de proveedores
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("addProveedorForm");
  if (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();

      const nombre = document.getElementById("nombre").value.trim();
      const email = document.getElementById("email").value.trim();
      const telefono = document.getElementById("telefono").value.trim();

      // Función interna asíncrona
      async function registrarProveedor() {
        try {
          const res = await fetch("backend/proveedores/add.php", {
            method: "POST",
            body: new URLSearchParams({
              nombre: nombre,
              email: email,
              telefono: telefono
            })
          });

          const data = await res.json();
          alert(data.message);
          cargarProveedores();
        } catch (err) {
          console.error("Error al registrar proveedor:", err);
          alert("Error de conexión con el servidor.");
        }
      }

      registrarProveedor();
    });
  }

  // Listar proveedores
  async function cargarProveedores() {
    try {
      const res = await fetch("backend/proveedores/list.php");
      const data = await res.json();

      if (data.status === "success") {
        let html = "<h3>Proveedores registrados</h3><ul>";
        data.proveedores.forEach(function (p) {
          html += "<li>" + p.nombre + " - " + p.email + " - " + p.telefono + "</li>";
        });
        html += "</ul>";
        document.getElementById("proveedoresList").innerHTML = html;
      }
    } catch (err) {
      console.error("Error al cargar proveedores:", err);
      alert("Error de conexión con el servidor.");
    }
  }

  cargarProveedores();
});
