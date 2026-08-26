<?php require_once("backend/auth/session_guard.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
   <?php include("menu.php"); ?>

   <main class="container mt-4">
     <!-- Encabezado -->
     <div class="mb-4 text-center">
       <h2 class="fw-bold">Panel de Control</h2>
       <p class="text-muted">Resumen de actividad y métricas principales</p>
     </div>

     <!-- Grid de métricas -->
     <div class="row g-4">
       <div class="col-md-3">
         <div class="card text-center p-3 h-100">
           <i class="fa-solid fa-file-invoice fa-2x text-primary mb-2"></i>
           <h6>Cotizaciones recientes</h6>
           <div id="cotizaciones" class="small text-muted"></div>
         </div>
       </div>
       <div class="col-md-3">
         <div class="card text-center p-3 h-100">
           <i class="fa-solid fa-box-open fa-2x text-warning mb-2"></i>
           <h6>Productos bajo stock</h6>
           <div id="bajoStock" class="small text-muted"></div>
         </div>
       </div>
       <div class="col-md-3">
         <div class="card text-center p-3 h-100">
           <i class="fa-solid fa-users fa-2x text-success mb-2"></i>
           <h6>Total clientes</h6>
           <div id="clientes" class="fw-bold"></div>
         </div>
       </div>
       <div class="col-md-3">
         <div class="card text-center p-3 h-100">
           <i class="fa-solid fa-clipboard-list fa-2x text-secondary mb-2"></i>
           <h6>Últimas acciones</h6>
           <div id="auditoria" class="small text-muted"></div>
         </div>
       </div>
     </div>

   </main>

   <?php include("footer.php"); ?>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
   <script src="js/dashboard.js"></script>
   <script>
   document.getElementById("logoutBtn").addEventListener("click", async () => {
     try {
       const res = await fetch("backend/auth/logout.php", {
         method: "POST",
         credentials: "include"
       });
       const data = await res.json();

       if (data.status === "success") {
         window.location.href = "login.php";
       } else {
         alert("Error al cerrar sesión");
       }
     } catch (err) {
       alert("Error de conexión con el servidor");
       console.error(err);
     }
   });
   </script>
</body>
</html>
