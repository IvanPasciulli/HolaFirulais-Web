<body>
  <!-- Sidebar -->
  <div class="sidebar d-flex flex-column p-3">
    <a href="home.php" class="d-flex align-items-center mb-3 text-decoration-none text-white">
      <img src="../../logorefugio.png" alt="Logo" class="img-fluid me-2" style="max-height: 40px;">
      <span class="fs-5 fw-bold">Hola, Firulais!</span>
    </a>

    <a href="solicitudes.php" class="sidebar-link">🐶 Solicitudes de adopción</a>

    <a class="d-flex justify-content-between align-items-center sidebar-link"
       data-bs-toggle="collapse" href="#submenuEventos" role="button" aria-expanded="false" aria-controls="submenuEventos">
      📅 Eventos <span class="ms-2">▼</span>
    </a>
    <div class="collapse ps-3" id="submenuEventos">
      <a href="eventos_proximos.php" class="sidebar-link d-block py-1">📆 Próximos eventos</a>
      <a href="cargar_evento.php" class="sidebar-link d-block py-1">➕ Cargar nuevo evento</a>
    </div>

    <a href="nuevo_admin.php" class="sidebar-link">👤 Añadir admin</a>
  </div>

<style>
body {
  margin: 0;
  font-family: Arial, sans-serif;
  background-color: #f8f9fa;
}

/* Sidebar fija con colores y estilos iguales al navbar */
.sidebar {
  position: fixed;
  top: 0;
  left: 0;
  width: 220px;
  height: 100vh;
  background-color: #90A540; /* mismo color que navbar */
  color: white;
  padding: 1rem;
  overflow-y: auto;
  z-index: 1000;
}

.sidebar a {
  color: #fff; /* blanco puro como navbar */
  text-decoration: none;
  display: block;
  padding: 10px;
  font-weight: 500;
  text-shadow: 0 0 4px rgba(0,0,0,0.6); /* mismo resplandor que navbar */
  transition: color 0.3s ease, transform 0.2s ease;
  border-radius: 5px;
}

.sidebar a:hover {
  color: #ff9d2dff; /* mismo hover que navbar */
  transform: scale(1.05);
}

/* Submenú dentro del sidebar */
.sidebar .collapse a {
  padding-left: 20px; /* indentación para sublinks */
}

/* Contenido principal a la derecha */
.main-content {
  margin-left: 220px;
  padding: 20px;
}

/* Responsive: sidebar arriba en móviles */
@media (max-width: 767px) {
  .sidebar {
    position: relative;
    width: 100%;
    height: auto;
  }
  .main-content {
    margin-left: 0;
  }
}
</style>

</body>
