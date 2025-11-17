<?php
// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "no_fts");

// Verificar conexión
if ($conexion->connect_error) {
  die("Error de conexión: " . $conexion->connect_error);
}

$mensaje = "";

// Si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"]);
  $clave = trim($_POST["clave"]);
  $clave_repetida = trim($_POST["clave_repetida"]);

  // Validaciones básicas
  if (!empty($email) && !empty($clave) && !empty($clave_repetida)) {
    if ($clave === $clave_repetida) {
      // Verificar si el correo ya existe
      $check = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
      $check->bind_param("s", $email);
      $check->execute();
      $check->store_result();

      if ($check->num_rows > 0) {
        $mensaje = "<div class='alert alert-warning'>⚠️ Ya existe un usuario con ese correo.</div>";
      } else {
       // Insertar nuevo usuario con SHA-256
$clave_hash = hash('sha256', $clave); // genera el mismo hash que SHA2('...', 256) en MySQL

$sql = "INSERT INTO usuarios (email, clave) VALUES (?, ?)";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("ss", $email, $clave_hash);




        if ($stmt->execute()) {
          $mensaje = "<div class='alert alert-success'>✅ Administrador agregado correctamente.</div>";
        } else {
          $mensaje = "<div class='alert alert-danger'>❌ Error al guardar el administrador: " . $conexion->error . "</div>";
        }
        $stmt->close();
      }

      $check->close();
    } else {
      $mensaje = "<div class='alert alert-warning'>⚠️ Las contraseñas no coinciden.</div>";
    }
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
  <title>Agregar nuevo administrador</title>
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
      max-width: 600px; 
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
    <h3 class="mb-4 text-center">👤 Agregar nuevo administrador</h3>

    <?php if (!empty($mensaje)) echo $mensaje; ?>

    <form method="POST" action="">
      <div class="mb-3">
        <label for="email" class="form-label">Correo electrónico</label>
        <input type="email" class="form-control" id="email" name="email" placeholder="admin@ejemplo.com" required>
      </div>

      <div class="mb-3">
        <label for="clave" class="form-label">Contraseña</label>
        <input type="password" class="form-control" id="clave" name="clave" required>
      </div>

      <div class="mb-3">
        <label for="clave_repetida" class="form-label">Repetir contraseña</label>
        <input type="password" class="form-control" id="clave_repetida" name="clave_repetida" required>
      </div>

      <div class="d-flex justify-content-between">
        <a href="home.php" class="btn btn-secondary">⬅️ Volver</a>
        <button type="submit" class="btn btn-success">💾 Guardar administrador</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
