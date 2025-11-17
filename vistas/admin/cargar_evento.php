<?php
// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "no_fts");

// Verificar conexión
if ($conexion->connect_error) {
  die("Error de conexión: " . $conexion->connect_error);
}

// Mensaje de resultado
$mensaje = "";

// Si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $titulo = trim($_POST["titulo"]);
  $contenido = trim($_POST["contenido"]);
  $fecha_evento = trim($_POST["fecha_evento"]); // Nueva fecha
  $id_usuario = 1; // Usuario de prueba

  if (!empty($titulo) && !empty($contenido) && !empty($fecha_evento)) {
    $sql = "INSERT INTO eventos (titulo, contenido, id_usuarios, fecha_evento) VALUES (?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssis", $titulo, $contenido, $id_usuario, $fecha_evento);

    if ($stmt->execute()) {
      $mensaje = "<div class='alert alert-success'>✅ Evento cargado correctamente.</div>";
    } else {
      $mensaje = "<div class='alert alert-danger'>❌ Error al guardar el evento: " . $conexion->error . "</div>";
    }
    $stmt->close();
  } else {
    $mensaje = "<div class='alert alert-warning'>⚠️ Completa todos los campos antes de enviar.</div>";
  }
}

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cargar nuevo evento</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; font-family: Arial, sans-serif; }

    /* Sidebar */
    .sidebar { height: 100vh; background: #90a540; color: white; padding-top: 1rem; position: fixed; }
    .sidebar a { color: white; text-decoration: none; display: block; padding: 10px; }
    .sidebar a:hover { background: #7c8936; border-radius: 5px; }

    /* Contenido principal */
    .main-content { margin-left: 16.6667%; padding: 2rem; }

    .container-form { 
      max-width: 700px; 
      background: white; 
      padding: 30px; 
      border-radius: 12px; 
      box-shadow: 0 2px 8px rgba(0,0,0,0.1); 
    }

    .btn-success { background-color: #90A540; border-color: #90A540; }
    .btn-success:hover { background-color: #7d9336; border-color: #7d9336; }
  </style>
</head>
<body>

<?php include '../../include/sidebar.php'; ?>
<!-- Contenido principal -->
<div class="main-content">
  <div class="container-form">
    <h3 class="mb-4 text-center">📌 Cargar nuevo evento</h3>

    <?php if (!empty($mensaje)) echo $mensaje; ?>

    <form method="POST" action="">
      <div class="mb-3">
        <label for="titulo" class="form-label">Título del evento</label>
        <input type="text" class="form-control" id="titulo" name="titulo" required>
      </div>

      <div class="mb-3">
        <label for="contenido" class="form-label">Descripción / Contenido</label>
        <textarea class="form-control" id="contenido" name="contenido" rows="5" required></textarea>
      </div>

      <div class="mb-3">
        <label for="fecha_evento" class="form-label">Fecha del evento</label>
        <input type="date" class="form-control" id="fecha_evento" name="fecha_evento" required>
      </div>

      <div class="d-flex justify-content-between">
        <a href="home.php" class="btn btn-secondary">⬅️ Volver</a>
        <button type="submit" class="btn btn-success">💾 Guardar evento</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
