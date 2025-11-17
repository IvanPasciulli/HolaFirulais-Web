<?php
// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "no_fts");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Contadores
$sql_adopcion = "SELECT COUNT(*) AS total FROM solicitudes WHERE id_estado = 2";
$res_adopcion = $conexion->query($sql_adopcion);
$total_adopcion = $res_adopcion->fetch_assoc()['total'];

$sql_perdidos = "SELECT COUNT(*) AS total FROM solicitudes WHERE id_estado = 1";
$res_perdidos = $conexion->query($sql_perdidos);
$total_perdidos = $res_perdidos->fetch_assoc()['total'];

$sql_solicitudes = "SELECT s.id, s.nombre_mascota, t.nombre_tipo, s.nombre_contacto, f.nombre_fase
                    FROM solicitudes s
                    INNER JOIN tipos t ON s.id_tipo = t.id_tipo
                    INNER JOIN fase f ON s.id_fase = f.id_fase
                    WHERE s.id_estado = 2
                    ORDER BY s.fecha_creacion DESC
                    LIMIT 5";
$res_solicitudes = $conexion->query($sql_solicitudes);

$sql_perdidos_tabla = "SELECT s.id, s.nombre_mascota, t.nombre_tipo, s.nombre_contacto, f.nombre_fase
                        FROM solicitudes s
                        INNER JOIN tipos t ON s.id_tipo = t.id_tipo
                        INNER JOIN fase f ON s.id_fase = f.id_fase
                        WHERE s.id_estado = 1
                        ORDER BY s.fecha_creacion DESC
                        LIMIT 5";
$res_perdidos_tabla = $conexion->query($sql_perdidos_tabla);

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard - Hola, Firulais!</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f8f9fa;
    margin: 0;
}

/* Navbar fijo arriba, pero al lado de sidebar */
.navbar {
    position: fixed;
    top: 0;
    left: 220px; /* ancho de sidebar */
    right: 0;
    z-index: 1050;
    height: 56px;
}

/* Sidebar fija a la izquierda con colores del navbar */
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
    color: #fff; /* blanco puro */
    text-decoration: none;
    display: block;
    padding: 10px;
    font-weight: 500;
    text-shadow: 0 0 4px rgba(0,0,0,0.6); /* resplandor como navbar */
    transition: color 0.3s ease, transform 0.2s ease;
    border-radius: 5px;
}

.sidebar a:hover {
    color: #ff9d2dff; /* hover dorado como navbar */
    transform: scale(1.05);
}

/* Submenú dentro del sidebar */
.sidebar .collapse a {
    padding-left: 20px; /* indentación para sublinks */
}

/* Contenido principal ajustado a sidebar y navbar */
.main-content {
    margin-left: 220px; /* ancho sidebar */
    padding: 80px 20px 20px 20px; /* top padding para navbar */
}

/* Responsive: sidebar y navbar en móviles */
@media (max-width: 767px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .navbar {
        position: relative;
        left: 0;
        width: 100%;
        margin-top: 0.5rem;
    }

    .main-content {
        margin-left: 0;
        padding-top: 20px;
    }
}
</style>


</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <a href="home.php" class="d-flex align-items-center mb-3 text-decoration-none">
    <img src="../logorefugio.png" alt="Logo" class="img-fluid me-2" style="max-height: 40px;">
    <span class="fs-5 fw-bold">Hola, Firulais!</span>
  </a>

  <a href="solicitudes.php">🐶 Solicitudes de adopción</a>

  <a class="d-flex justify-content-between align-items-center" 
     data-bs-toggle="collapse" 
     href="#submenuEventos" 
     role="button" 
     aria-expanded="false" 
     aria-controls="submenuEventos">
    📅 Eventos <span class="ms-2">▼</span>
  </a>
  <div class="collapse ps-3" id="submenuEventos">
    <a href="eventos_proximos.php" class="d-block py-1">📆 Próximos eventos</a>
    <a href="cargar_evento.php" class="d-block py-1">➕ Cargar nuevo evento</a>
  </div>

  <a href="#">⚙️ Configuración</a>
</div>

<!-- Navbar -->
<nav class="navbar navbar-light bg-light shadow-sm">
  <div class="container-fluid d-flex justify-content-between">
    <span class="navbar-brand mb-0 h5">Panel de Administración</span>
    <a href="../index.php" class="btn btn-outline-danger btn-sm">Cerrar Sesión</a>
  </div>
</nav>

<!-- Main Content -->
<div class="main-content">

  <!-- Stats -->
  <div class="row text-center mb-4">
    <div class="col-md-4 mb-3">
      <div class="card shadow-sm p-3">
        <h5>🐶 Animales en adopción</h5>
        <h2><?= $total_adopcion ?></h2>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="card shadow-sm p-3">
        <h5>🏠 Animales perdidos</h5>
        <h2><?= $total_perdidos ?></h2>
      </div>
    </div>
  </div>

  <!-- Últimas solicitudes de adopción -->
  <div class="card shadow-sm p-3 mb-4">
    <h5 class="mb-3">📋 Últimos animales en adopción</h5>
    <table class="table table-striped">
      <thead>
        <tr>
          <th>Nombre del animal</th>
          <th>Raza</th>
          <th>Donante</th>
          <th>Fase</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $res_solicitudes->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['nombre_mascota']) ?></td>
          <td><?= htmlspecialchars($row['nombre_tipo']) ?></td>
          <td><?= htmlspecialchars($row['nombre_contacto']) ?></td>
          <td><?= htmlspecialchars($row['nombre_fase']) ?></td>
          <td>
            <a href="editar_solicitud.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">✏️ Editar</a>
            <a href="borrar_solicitud.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de borrar esta solicitud?');">🗑️ Borrar</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <!-- Últimas solicitudes de animales perdidos -->
  <div class="card shadow-sm p-3">
    <h5 class="mb-3">📋 Últimos animales perdidos</h5>
    <table class="table table-striped">
      <thead>
        <tr>
          <th>Nombre del animal</th>
          <th>Raza</th>
          <th>Contacto</th>
          <th>Fase</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $res_perdidos_tabla->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['nombre_mascota']) ?></td>
          <td><?= htmlspecialchars($row['nombre_tipo']) ?></td>
          <td><?= htmlspecialchars($row['nombre_contacto']) ?></td>
          <td><?= htmlspecialchars($row['nombre_fase']) ?></td>
          <td>
            <a href="editar_solicitud.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">✏️ Editar</a>
            <a href="borrar_solicitud.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de borrar esta solicitud?');">🗑️ Borrar</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
