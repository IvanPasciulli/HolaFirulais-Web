<?php
$conexion = new mysqli("localhost", "root", "", "no_fts");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$mensaje = "";
$fases_result = $conexion->query("SELECT id_fase, nombre_fase FROM fase");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $nombre_mascota = trim($_POST['nombre_mascota']);
    $id_tipo = intval($_POST['id_tipo']);
    $nombre_contacto = trim($_POST['nombre_contacto']);
    $telefono_contacto = trim($_POST['telefono_contacto']);
    $email_contacto = trim($_POST['email_contacto']);
    $id_fase = intval($_POST['id_fase']);
    $descripcion = trim($_POST['descripcion']); // Descripción de la mascota

    $sql = "UPDATE solicitudes 
            SET nombre_mascota = ?, id_tipo = ?, nombre_contacto = ?, telefono_contacto = ?, email_contacto = ?, id_fase = ?, descripcion = ?
            WHERE id = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sisisssi", $nombre_mascota, $id_tipo, $nombre_contacto, $telefono_contacto, $email_contacto, $id_fase, $descripcion, $id);
    if ($stmt->execute()) {
        $mensaje = "<div class='alert alert-success'>✅ Solicitud actualizada correctamente.</div>";
    } else {
        $mensaje = "<div class='alert alert-danger'>❌ Error al actualizar: " . $conexion->error . "</div>";
    }
    $stmt->close();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM solicitudes WHERE id = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    if ($resultado->num_rows > 0) {
        $solicitud = $resultado->fetch_assoc();
        $img_path = !empty($solicitud['imagen']) && file_exists("../../img/".$solicitud['imagen'])
                    ? "../../img/".$solicitud['imagen']
                    : "../../img/perrito.jpg";
    } else {
        echo "Solicitud no encontrada."; exit;
    }
    $stmt->close();
} else {
    echo "ID de solicitud no proporcionado."; exit;
}

$tipos_result = $conexion->query("SELECT id_tipo, nombre_tipo FROM tipos");
$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Editar Solicitud</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: Arial, sans-serif; background-color: #f8f9fa; }
.sidebar { height: 100vh; background: #90a540; color: white; padding-top: 1rem; position: fixed; }
.sidebar a { color: white; text-decoration: none; display: block; padding: 10px; }
.sidebar a:hover { background: #7c8936; border-radius: 5px; }

.main-content { margin-left: 16.6667%; padding: 2rem; }

.container-form {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    max-width: 700px;
    margin: auto;
}

.preview-img {
    max-width: 100%;
    max-height: 300px;
    border-radius: 10px;
    margin-bottom: 15px;
    object-fit: cover;
    border: 2px solid #ccc;
}
</style>
</head>
<body>

<?php include '../../include/sidebar.php'; ?>

<div class="main-content">
  <div class="container-form">
    <h3 class="mb-4 text-center">✏️ Editar Solicitud</h3>

    <?php if (!empty($mensaje)) echo $mensaje; ?>

    <form method="POST" action="">
      <input type="hidden" name="id" value="<?= $solicitud['id'] ?>">

	      <h5 class="mt-4">Datos de la mascota</h5>	
	
      <div class="mb-3">
          <label class="form-label">Nombre del animal</label>
          <input type="text" class="form-control" name="nombre_mascota" value="<?= htmlspecialchars($solicitud['nombre_mascota']) ?>" required>
      </div>

      <div class="mb-3">
          <label class="form-label">Tipo</label>
          <select name="id_tipo" class="form-select" required>
              <?php while ($tipo = $tipos_result->fetch_assoc()): ?>
                  <option value="<?= $tipo['id_tipo'] ?>" <?= $tipo['id_tipo'] == $solicitud['id_tipo'] ? 'selected' : '' ?>>
                      <?= htmlspecialchars($tipo['nombre_tipo']) ?>
                  </option>
              <?php endwhile; ?>
          </select>
      </div>
	  
	        <!-- Descripción de la mascota -->
      <div class="mb-3">
          <label class="form-label">Descripción de la mascota</label>
          <textarea class="form-control" name="descripcion" rows="4" placeholder="Describe a la mascota..."><?= htmlspecialchars($solicitud['descripcion']) ?></textarea>
      </div>

      <!-- Datos del adoptante -->
      <h5 class="mt-4">Datos de contacto</h5>	

      <div class="mb-3">
          <label class="form-label">Nombre del contacto</label>
          <input type="text" class="form-control" name="nombre_contacto" value="<?= htmlspecialchars($solicitud['nombre_contacto']) ?>" required>
      </div>

      <div class="mb-3">
          <label class="form-label">Teléfono</label>
          <input type="text" class="form-control" name="telefono_contacto" value="<?= htmlspecialchars($solicitud['telefono_contacto']) ?>" required>
      </div>

      <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" name="email_contacto" value="<?= htmlspecialchars($solicitud['email_contacto']) ?>">
      </div>


	  
      <div class="mb-3">
          <label class="form-label">Fase</label>
          <select name="id_fase" class="form-select" required>
              <?php while ($fase = $fases_result->fetch_assoc()): ?>
                  <option value="<?= $fase['id_fase'] ?>" <?= $fase['id_fase'] == $solicitud['id_fase'] ? 'selected' : '' ?>>
                      <?= htmlspecialchars($fase['nombre_fase']) ?>
                  </option>
              <?php endwhile; ?>
          </select>
      </div>



      <!-- Imagen -->
      <div class="mb-3 text-center">
          <label class="form-label">📷 Imagen subida por el usuario:</label><br>
          <img src="<?= htmlspecialchars($img_path) ?>" alt="Imagen de <?= htmlspecialchars($solicitud['nombre_mascota']) ?>" class="preview-img">
          <?php if (empty($solicitud['imagen']) || !file_exists("../../img/".$solicitud['imagen'])): ?>
              <p class="text-danger">⚠️ No se ha subido ninguna imagen o el archivo no existe.</p>
          <?php endif; ?>
      </div>

      <div class="d-flex justify-content-between">
          <a href="home.php" class="btn btn-secondary">⬅ Volver</a>
          <button type="submit" class="btn btn-success">💾 Guardar cambios</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
