<?php
// Conexion a la base de datos
$conexion = new mysqli("localhost", "root", "", "no_fts");

// Verificar conexion
if ($conexion->connect_error) {
  die("Error de conexion: " . $conexion->connect_error);
}

// Obtener todos los eventos futuros ordenados por fecha del evento
$sql = "SELECT e.id, e.titulo, e.contenido, e.fecha_evento, e.fecha_publicacion, u.email 
        FROM eventos e 
        INNER JOIN usuarios u ON e.id_usuarios = u.id 
        WHERE e.fecha_evento >= CURDATE()
        ORDER BY e.fecha_evento ASC";
$resultado = $conexion->query($sql);

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Próximos Eventos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; font-family: Arial, sans-serif; }
    .sidebar { height: 100vh; background: #90a540; color: white; padding-top: 1rem; position: fixed; }
    .sidebar a { color: white; text-decoration: none; display: block; padding: 10px; }
    .sidebar a:hover { background: #7c8936; border-radius: 5px; }
    .main-content { margin-left: 16.6667%; padding: 2rem; } /* col-md-2 = 16.6667% */
    .card { border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    h3 { color: #4b6043; }
    .btn-success { background-color: #90A540; border-color: #90A540; }
    .btn-success:hover { background-color: #7d9336; border-color: #7d9336; }
    .navbar { z-index: 1000; margin-left:16.6667%; }
  </style>
</head>
<body>

<?php include '../../include/sidebar.php'; ?>
<!-- Contenido principal -->
<div class="main-content">
 
  <div class="container-fluid pt-5 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="mb-0">📅 Próximos Eventos</h3>
      <a href="cargar_evento.php" class="btn btn-success">➕ Nuevo Evento</a>
    </div>

    <?php if ($resultado->num_rows > 0): ?>
      <?php while ($row = $resultado->fetch_assoc()): ?>
        <div class="card mb-3 p-3 d-flex justify-content-between align-items-start">
          <div>
            <h4 class="text-primary"><?= htmlspecialchars($row["titulo"]) ?></h4>
            <p class="mb-2"><?= nl2br(htmlspecialchars($row["contenido"])) ?></p>
            <div class="text-muted small">
              📅 Evento el <?= date("d/m/Y", strtotime($row["fecha_evento"])) ?> 
              | Publicado por <?= htmlspecialchars($row["email"]) ?>
            </div>
          </div>
          <div>
            <!-- Boton eliminar -->
            <form method="POST" action="eliminar_evento.php" onsubmit="return confirm('¿Estás seguro de eliminar este evento?');">
              <input type="hidden" name="id_evento" value="<?= $row['id'] ?>">
              <button type="submit" class="btn btn-danger btn-sm">🗑️ Eliminar</button>
            </form>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="alert alert-info">No hay eventos próximos cargados aún.</div>
    <?php endif; ?>

    <div class="mt-4">
      <a href="home.php" class="btn btn-secondary">⬅️ Volver al Panel</a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
