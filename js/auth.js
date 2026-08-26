// Script de autenticación (login)
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("loginForm");
  if (!form) return;

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();

    async function enviarLogin() {
      try {
        // Ruta relativa porque backend está dentro de frontend
        const res = await fetch("backend/auth/login.php", {
          method: "POST",
          body: new URLSearchParams({ email: email, password: password })
        });

        const data = await res.json();

        if (data.status === "success") {
          window.location.href = "dashboard.html";
        } else {
          alert(data.message);
        }
      } catch (err) {
        console.error("Error en login:", err);
        alert("Error de conexión con el servidor.");
      }
    }

    enviarLogin();
  });
});
