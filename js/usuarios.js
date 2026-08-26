// Script para gestión de usuarios
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("addUserForm");
  if (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();

      const nombre = document.getElementById("nombre").value.trim();
      const email = document.getElementById("email").value.trim();
      const password = document.getElementById("password").value.trim();
      const rol = document.getElementById("rol").value;

      // Función interna asíncrona
      async function registrarUsuario() {
        try {
          const res = await fetch("backend/usuarios/add.php", {
            method: "POST",
            body: new URLSearchParams({
              nombre: nombre,
              email: email,
              password: password,
              rol: rol
            })
          });

          const data = await res.json();
          alert(data.message);
          cargarUsuarios();
        } catch (err) {
          console.error("Error al registrar usuario:", err);
          alert("Error de conexión con el servidor.");
        }
      }

      registrarUsuario();
    });
  }

  // Listar usuarios
  async function cargarUsuarios() {
    try {
      const res = await fetch("backend/usuarios/list.php");
      const data = await res.json();

      if (data.status === "success") {
        let html = "<h3>Usuarios registrados</h3><ul>";
        data.usuarios.forEach(function (u) {
          html += "<li>" + u.nombre + " - " + u.email + " - " + u.rol + "</li>";
        });
        html += "</ul>";
        document.getElementById("usuariosList").innerHTML = html;
      }
    } catch (err) {
      console.error("Error al cargar usuarios:", err);
      alert("Error de conexión con el servidor.");
    }
  }

  cargarUsuarios();
});
