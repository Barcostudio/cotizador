// Script para gestión de cotizaciones
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("addCotizacionForm");
  if (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();

      const cliente = document.getElementById("cliente").value.trim();
      const producto = document.getElementById("producto").value.trim();
      const cantidad = document.getElementById("cantidad").value.trim();

      // Función interna asíncrona
      async function registrarCotizacion() {
        try {
          const res = await fetch("backend/cotizaciones/create.php", {
            method: "POST",
            body: new URLSearchParams({
              cliente: cliente,
              producto: producto,
              cantidad: cantidad
            })
          });

          const data = await res.json();
          alert(data.message);
          cargarCotizaciones();
        } catch (err) {
          console.error("Error al registrar cotización:", err);
          alert("Error de conexión con el servidor.");
        }
      }

      registrarCotizacion();
    });
  }

  // Listar cotizaciones
  async function cargarCotizaciones() {
    try {
      const res = await fetch("backend/cotizaciones/list.php");
      const data = await res.json();

      if (data.status === "success") {
        let html = "<h3>Cotizaciones recientes</h3><ul>";
        data.cotizaciones.forEach(function (c) {
          html += "<li>Folio: " + c.folio + " - Cliente: " + c.cliente + " - Total: " + c.total + "</li>";
        });
        html += "</ul>";
        document.getElementById("cotizacionesList").innerHTML = html;
      }
    } catch (err) {
      console.error("Error al cargar cotizaciones:", err);
      alert("Error de conexión con el servidor.");
    }
  }

  cargarCotizaciones();
});
