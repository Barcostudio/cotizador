// Script para cargar datos del dashboard
document.addEventListener("DOMContentLoaded", function () {
  async function cargarDashboard() {
    try {
      const res = await fetch("backend/dashboard.php", {
        method: "GET",
        credentials: "include"
      });
      const data = await res.json();

      if (data.status === "success") {
        // Cotizaciones recientes
        document.getElementById("cotizaciones").innerHTML =
          "<h3>Cotizaciones recientes</h3><pre>" +
          JSON.stringify(data.dashboard.cotizaciones, null, 2) + "</pre>";

        // Productos bajo stock
        document.getElementById("bajoStock").innerHTML =
          "<h3>Productos bajo stock</h3><pre>" +
          JSON.stringify(data.dashboard.bajo_stock, null, 2) + "</pre>";

        // Total clientes
        document.getElementById("clientes").innerHTML =
          "<h3>Total clientes</h3>" + data.dashboard.clientes.total;

        // Últimas acciones en auditoría
        document.getElementById("auditoria").innerHTML =
          "<h3>Últimas acciones</h3><pre>" +
          JSON.stringify(data.dashboard.auditoria, null, 2) + "</pre>";
      } else {
        alert(data.message || "No se pudo cargar el dashboard.");
      }
    } catch (err) {
      console.error("Error en dashboard:", err);
      alert("Error de conexión con el servidor.");
    }
  }

  // Ejecutar carga al iniciar
  cargarDashboard();
});
