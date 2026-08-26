// Script para gestión de clientes
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("addClienteForm");
  if (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();

      const nombre = document.getElementById("nombre").value.trim();
      const email = document.getElementById("email").value.trim();
      const telefono = document.getElementById("telefono").value.trim();

      // Función interna asíncrona
      async function registrarCliente() {
        try {
          const res = await fetch("backend/clientes/add.php", {
            method: "POST",
            body: new URLSearchParams({
              nombre: nombre,
              email: email,
              telefono: telefono
            })
          });

          const data = await res.json();
          alert(data.message);
          cargarClientes();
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
      const res = await fetch("backend/clientes/historial.php");
      const data = await res.json();

      if (data.status === "success") {
        let html = "<h3>Clientes registrados</h3><ul>";
        data.clientes.forEach(function (c) {
          html += "<li>" + c.nombre + " - " + c.email + " - " + c.telefono + "</li>";
        });
        html += "</ul>";
        document.getElementById("clientesList").innerHTML = html;
      }
    } catch (err) {
      console.error("Error al cargar clientes:", err);
      alert("Error de conexión con el servidor.");
    }
  }

  cargarClientes();
});
