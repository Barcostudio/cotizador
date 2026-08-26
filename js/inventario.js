// Script para gestión de inventario
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("addInventarioForm");
  if (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();

      const producto = document.getElementById("producto").value.trim();
      const cantidad = document.getElementById("cantidad").value.trim();
      const tipo = document.getElementById("tipo").value;

      // Función interna asíncrona
      async function registrarInventario() {
        try {
          const res = await fetch("backend/inventario/add.php", {
            method: "POST",
            body: new URLSearchParams({
              producto: producto,
              cantidad: cantidad,
              tipo: tipo
            })
          });

          const data = await res.json();
          alert(data.message);
          cargarInventario();
        } catch (err) {
          console.error("Error al registrar inventario:", err);
          alert("Error de conexión con el servidor.");
        }
      }

      registrarInventario();
    });
  }

  // Listar inventario
  async function cargarInventario() {
    try {
      const res = await fetch("backend/inventario/stock.php");
      const data = await res.json();

      if (data.status === "success") {
        let html = "<h3>Inventario actual</h3><ul>";
        data.inventario.forEach(function (i) {
          html += "<li>" + i.producto + " - Stock: " + i.stock + "</li>";
        });
        html += "</ul>";
        document.getElementById("inventarioList").innerHTML = html;
      }
    } catch (err) {
      console.error("Error al cargar inventario:", err);
      alert("Error de conexión con el servidor.");
    }
  }

  cargarInventario();
});
