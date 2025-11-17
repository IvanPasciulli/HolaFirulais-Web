<?php
// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "no_fts");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Mascotas para adopción aprobadas (últimos 3)
$sql_adopcion = "SELECT s.id, s.nombre_mascota, s.descripcion, t.nombre_tipo, s.imagen
                 FROM solicitudes s
                 JOIN tipos t ON s.id_tipo = t.id_tipo
                 JOIN estado e ON s.id_estado = e.id_estado
                 JOIN fase f ON s.id_fase = f.id_fase
                 WHERE e.nombre_estado = 'Adopcion' AND f.nombre_fase = 'Aprobada'
                 ORDER BY s.fecha_creacion DESC
                 LIMIT 3";
$result_adopcion = $conexion->query($sql_adopcion);
if (!$result_adopcion) {
    $result_adopcion = new stdClass();
    $result_adopcion->num_rows = 0;
}

// Mascotas perdidas aprobadas (últimos 3)
$sql_perdidos = "SELECT s.id, s.nombre_mascota, s.descripcion, t.nombre_tipo, s.imagen,
                        s.nombre_contacto, s.email_contacto, s.telefono_contacto
                 FROM solicitudes s
                 JOIN tipos t ON s.id_tipo = t.id_tipo
                 JOIN estado e ON s.id_estado = e.id_estado
                 JOIN fase f ON s.id_fase = f.id_fase
                 WHERE e.nombre_estado = 'Perdido' AND f.nombre_fase = 'Aprobada'
                 ORDER BY s.fecha_creacion DESC
                 LIMIT 3";
$result_perdidos = $conexion->query($sql_perdidos);
if (!$result_perdidos) {
    $result_perdidos = new stdClass();
    $result_perdidos->num_rows = 0;
}

// Próximos 2 eventos
$sql_eventos = "SELECT titulo, contenido, fecha_evento 
                FROM eventos 
                WHERE fecha_evento >= CURDATE()
                ORDER BY fecha_evento ASC 
                LIMIT 2";
$result_eventos = $conexion->query($sql_eventos);
if (!$result_eventos) {
    $result_eventos = new stdClass();
    $result_eventos->num_rows = 0;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Inicio - Hola, Firulais!</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    html, body { height: 100%; }
    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    main { flex: 1; }

    html { scroll-behavior: smooth; }
    .hero { background: url('https://placedog.net/1200/400') no-repeat center center; background-size: cover; height: 60vh; display: flex; align-items: center; justify-content: center; color: white; text-shadow: 2px 2px 5px rgba(0,0,0,0.6); }
    .dog-card img { height: 200px; object-fit: cover; border-radius: 10px; }
    .bg-custom { background-color: #90A540 !important; }
    .btn-adopcion { background-color: #ff7308ff !important; color: white !important; }
    .btn-adopcion:hover { background-color: #ff9d2dff !important; color: #000 !important; }
    .btn-perdida { background-color: #ff7308ff !important; color: #ffffffff !important; }
    .btn-perdida:hover { background-color: #ff9d2dff  !important; color: #000 !important; }
  /* 🔹 Mismo diseño y color que includes/navbar.php */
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
.hero-text {
  display: inline-block;
  background-color: rgba(0, 0, 0, 0.6); /* marco negro semitransparente */
  padding: 20px;
  border-radius: 10px;
}

.hero-text h1,
.hero-text p {
  color: #fff;
  margin: 0;
}

  </style>
</head>
<body>

<!-- index.php -->
<nav class="navbar navbar-expand-lg navbar-dark bg-custom fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
      <img 
        src="logorefugio.png" 
        alt="Logo" 
        class="img-fluid me-2" 
        style="
          max-height: 40px; 
          transform: scale(1.3); 
          transform-origin: left center; 
          transition: transform 0.3s ease;
        "

      >
      Hola, Firulais!
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="vistas/daradopcion.php">Dar en adopción</a></li>
        <li class="nav-item"><a class="nav-link" href="vistas/perdida.php">Se perdió mi animal</a></li>
        <li class="nav-item"><a class="nav-link" href="vistas/lista_adopcion.php">Adoptar</a></li>
        <li class="nav-item"><a class="nav-link" href="vistas/lista_perdidos.php">Perdidos</a></li>
        <li class="nav-item"><a class="nav-link" href="vistas/lista_eventos.php">Eventos</a></li>
      </ul>
    </div>
  </div>
</nav>


  <main>
    
<header class="hero text-center">
  <div class="hero-text p-3">
    <h1 class="display-4 fw-bold">Adopta, salva una vida 🐶</h1>
    <p class="lead">Todos merecen un hogar lleno de amor.</p>
    <a href="vistas/daradopcion.php" class="btn btn-lg btn-adopcion">Dar en adopción</a>
    <a href="vistas/perdida.php" class="btn btn-lg btn-perdida">Perdí a mi mascota</a>
  </div>
</header>


    <!-- Mascotas en adopción -->
    <section class="container my-5">
      <h2 class="text-center mb-4">🐕 Adoptá un amigo</h2>
      <div class="row g-4">
        <?php if($result_adopcion->num_rows > 0): ?>
          <?php while($row = $result_adopcion->fetch_assoc()): ?>
            <?php $img_path = !empty($row['imagen']) && file_exists("img/".$row['imagen']) ? "img/".$row['imagen'] : "img/perrito.jpg"; ?>
            <div class="col-md-4">
              <div class="card dog-card shadow-sm">
                <img src="<?= htmlspecialchars($img_path) ?>" class="rounded mx-auto d-block" alt="Imagen de <?= htmlspecialchars($row['nombre_mascota']) ?>">
                <div class="card-body">
                  <h5 class="card-title mt-2"><?= htmlspecialchars($row['nombre_mascota']) ?></h5>
                  <p class="card-text"><?= nl2br(htmlspecialchars($row['descripcion'])) ?></p>
                  <span class="badge bg-secondary"><?= htmlspecialchars($row['nombre_tipo']) ?></span>
                </div>
                <div class="card-footer text-center">
                  <a href="vistas/adopcion.php?id=<?= $row['id'] ?>" class="btn btn-adopcion w-100">Adoptar</a>
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <p class="text-center">No hay mascotas disponibles para adopción en este momento.</p>
        <?php endif; ?>
      </div>
    </section>

    <!-- Mascotas perdidas -->
    <section class="container my-5">
      <h2 class="text-center mb-4">😿 Animales perdidos</h2>
      <div class="row g-4">
        <?php if ($result_perdidos->num_rows > 0): ?>
          <?php while ($row = $result_perdidos->fetch_assoc()): ?>
            <?php
              $imagen = $row['imagen'];
              $img_path = (!empty($imagen) && file_exists("img/".$imagen)) ? "img/".$imagen : "img/perrito.jpg";
            ?>
            <div class="col-md-4">
              <div class="card dog-card shadow-sm">
                <img src="<?= htmlspecialchars($img_path) ?>" class="rounded mx-auto d-block" alt="Imagen de <?= htmlspecialchars($row['nombre_mascota']) ?>">
                <div class="card-body">
                  <h5 class="card-title text-danger mt-2"><?= htmlspecialchars($row['nombre_mascota']) ?></h5>
                  <p class="card-text"><?= nl2br(htmlspecialchars($row['descripcion'])) ?></p>
                  <span class="badge bg-secondary"><?= htmlspecialchars($row['nombre_tipo']) ?></span>
                  <hr>
                  <h6>Contacto</h6>
                  <p class="mb-1"><strong>Nombre:</strong> <?= htmlspecialchars($row['nombre_contacto'] ?? 'N/A') ?></p>
                  <p class="mb-1"><strong>Email:</strong> <a href="mailto:<?= htmlspecialchars($row['email_contacto'] ?? '') ?>"><?= htmlspecialchars($row['email_contacto'] ?? 'N/A') ?></a></p>
                  <p class="mb-0"><strong>Teléfono:</strong> <a href="tel:<?= htmlspecialchars($row['telefono_contacto'] ?? '') ?>"><?= htmlspecialchars($row['telefono_contacto'] ?? 'N/A') ?></a></p>
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <p class="text-center">No hay animales perdidos reportados en este momento.</p>
        <?php endif; ?>
      </div>
    </section>

    <!-- Eventos dinámicos -->
    <section id="eventos" class="bg-light py-5">
      <div class="container">
        <h2 class="text-center mb-4">📅 Próximos eventos</h2>
        <div class="row g-4">
          <?php if ($result_eventos->num_rows > 0): ?>
            <?php while ($row = $result_eventos->fetch_assoc()): ?>
              <div class="col-md-6">
                <div class="card shadow-sm p-3">
                  <h5><?= htmlspecialchars($row['titulo']) ?></h5>
                  <p><strong>Fecha:</strong> <?= date("d/m/Y", strtotime($row['fecha_evento'])) ?></p>
                  <p><?= nl2br(htmlspecialchars($row['contenido'])) ?></p>
                </div>
              </div>
            <?php endwhile; ?>
          <?php else: ?>
            <div class="col-12">
              <div class="alert alert-info text-center">
                No hay eventos cargados todavía. ¡Próximamente novedades!
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer externo -->
  <?php include 'include\footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$conexion->close();
?>
