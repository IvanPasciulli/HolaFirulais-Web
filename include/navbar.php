<!-- includes/navbar.php -->
<nav class="navbar navbar-expand-lg navbar-dark bg-custom fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="../index.php">
      <img 
        src="../logorefugio.png" 
        alt="Logo" 
        class="img-fluid me-2" 
        style="max-height: 40px; transform: scale(1.2); transform-origin: left center;"
      >
      <span class="d-none d-lg-inline">Hola, Firulais!</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="../index.php">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="daradopcion.php">Dar en adopción</a></li>
        <li class="nav-item"><a class="nav-link" href="perdida.php">Se perdió mi animal</a></li>
        <li class="nav-item"><a class="nav-link" href="lista_adopcion.php">Adoptar</a></li>
        <li class="nav-item"><a class="nav-link" href="lista_perdidos.php">Perdidos</a></li>
		<li class="nav-item"><a class="nav-link" href="lista_eventos.php">Eventos</a></li>
      </ul>
    </div>
  </div>
</nav>



<style>
  /* 🔹 Mejora de visibilidad en el navbar */
  .navbar-dark .navbar-nav .nav-link {
    color: #fff !important; /* blanco puro */
    font-weight: 500;
    text-shadow: 0 0 4px rgba(0,0,0,0.6); /* leve resplandor oscuro */
    transition: color 0.3s ease, transform 0.2s ease;
  }

  .navbar-dark .navbar-nav .nav-link:hover,
  .navbar-dark .navbar-nav .nav-link.active {
    color: #ff9d2dff !important; /* dorado cálido al pasar el mouse */
    transform: scale(1.05);
  }

  /* Asegura que el navbar esté sobre el fondo */
  .navbar {
    position: relative;
    z-index: 10;
  }

  /* Logo y texto responsive */
  @media (max-width: 992px) {
    .navbar-brand span {
      display: none; /* Oculta "Hola, Firulais!" en pantallas pequeñas */
    }
  }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
