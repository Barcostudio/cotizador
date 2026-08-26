// Script de inicialización: verifica sesión y maneja logout
document.addEventListener("DOMContentLoaded", function () {
  // Verificar sesión al cargar la página
  async function verificarSesion() {
    try {
      const res = await fetch("backend/auth/session.php");
      const data = await res.json();

      if (data.status === "inactive") {
        // Si no hay sesión activa, redirigir al login
        window.location.href = "login.html";
      } else {
        console.log("Sesión activa:", data.user);
        // Aquí puedes mostrar el nombre del usuario en el dashboard si quieres
        const userLabel = document.getElementById("userLabel");
        if (userLabel && data.user.nombre) {
          userLabel.textContent = data.user.nombre;
        }
      }
    } catch (err) {
      console.error("Error verificando sesión:", err);
      alert("Error de conexión con el servidor.");
    }
  }

  verificarSesion();

  // Manejo de logout
  const logoutBtn = document.getElementById("logoutBtn");
  if (logoutBtn) {
    logoutBtn.addEventListener("click", async function () {
      try {
        const res = await fetch("backend/auth/logout.php");
        const data = await res.json();

        if (data.status === "success") {
          window.location.href = "login.html";
        } else {
          alert("Error al cerrar sesión");
        }
      } catch (err) {
        console.error("Error en logout:", err);
        alert("Error de conexión con el servidor.");
      }
    });
  }
});
