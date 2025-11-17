<?php
// ==== CONEXIÓN A LA BASE DE DATOS ====
$host = "localhost";
$user = "root";
$password = "";
$dbname = "no_fts";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
  die("Error de conexión: " . $conn->connect_error);
}

// ==== CAPTURAR DATOS DEL FORMULARIO ====
$nombre           = $_POST['nombre'];
$email            = $_POST['email'];
$telefono         = $_POST['telefono'];
$nombre_mascota   = $_POST['nombre_mascota'];
$tipo_mascota     = $_POST['tipo'];
$descripcion      = $_POST['descripcion'];

// ==== OBTENER id_tipo ====
$sqlTipo = "SELECT id_tipo FROM tipos WHERE nombre_tipo = ?";
$stmtTipo = $conn->prepare($sqlTipo);
$stmtTipo->bind_param("s", $tipo_mascota);
$stmtTipo->execute();
$resultTipo = $stmtTipo->get_result();
if ($resultTipo->num_rows === 0) die("Error: Tipo de mascota no válido.");
$id_tipo = $resultTipo->fetch_assoc()['id_tipo'];

// ==== id_estado: Perdido ====
$sqlEstado = "SELECT id_estado FROM estado WHERE nombre_estado = 'Perdido'";
$resultEstado = $conn->query($sqlEstado);
$id_estado = $resultEstado->fetch_assoc()['id_estado'] ?? die("Error: Estado 'Perdido' no encontrado.");

// ==== id_fase: Pendiente ====
$sqlFase = "SELECT id_fase FROM fase WHERE nombre_fase = 'Pendiente'";
$resultFase = $conn->query($sqlFase);
$id_fase = $resultFase->fetch_assoc()['id_fase'] ?? die("Error: Fase 'Pendiente' no encontrada.");

// ==== PROCESAR IMAGEN ====
$imagen_nombre = "perrito.jpg"; // Valor por defecto

if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
  $fileTmpPath = $_FILES['imagen']['tmp_name'];
  $fileName = $_FILES['imagen']['name'];
  $fileSize = $_FILES['imagen']['size'];
  $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

  $allowedExtensions = ['jpg', 'jpeg', 'png'];

  if (in_array($fileExtension, $allowedExtensions) && $fileSize <= 2 * 1024 * 1024) {
      $newFileName = uniqid('mascota_', true) . '.' . $fileExtension;
      $destPath = "../img/" . $newFileName;
      if (move_uploaded_file($fileTmpPath, $destPath)) {
          $imagen_nombre = $newFileName;
      }
  }
}

// ==== INSERTAR EN solicitudes sin id_exp ====
$sql = "INSERT INTO solicitudes 
(nombre_mascota, descripcion, nombre_contacto, telefono_contacto, email_contacto, id_tipo, id_estado, id_fase, imagen)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssiiss", $nombre_mascota, $descripcion, $nombre, $telefono, $email, $id_tipo, $id_estado, $id_fase, $imagen_nombre);
$exito = $stmt->execute();

$conn->close();
?>

<!-- ==== RESPUESTA HTML ==== -->
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Publicación enviada - ONG Patitas Felices</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  html { scroll-behavior: smooth; }

  .hero {
    background: url('https://placedog.net/1200/400') no-repeat center center;
    background-size: cover;
    height: 60vh;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-shadow: 2px 2px 5px rgba(0,0,0,0.6);
  }

  .bg-custom { background-color: #90A540 !important; }

  /* BOTÓN "Volver" con detalles visuales */
  .btn-navcolor {
    background-color: #90A540 !important; /* mantiene el verde original */
    color: #fff !important;
    border: none;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    padding: 10px 25px;
    font-size: 1rem;
    transition: all 0.3s ease;
  }

  .btn-navcolor:hover {
    background-color: #7d9138 !important; /* verde más oscuro al pasar el mouse */
    transform: scale(1.05);
    box-shadow: 0 6px 14px rgba(0,0,0,0.35);
    color: #fff !important;
  }
</style>

</head>
<body>

<?php include '../include/navbar.php'; ?>

<div class="container py-5 mt-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow-sm p-4 text-center">
        <?php if ($exito): ?>
          <h2>📢 ¡Tu publicación fue realizada!</h2>
          <p class="lead">Esperamos que pronto puedas reencontrarte con tu mascota 💚</p>
          <a href="../index.php" class="btn btn-navcolor mt-3">Volver al inicio</a>
        <?php else: ?>
          <h2>⚠️ Hubo un error</h2>
          <p>No pudimos procesar la publicación. Intentalo más tarde.</p>
          <a href="perdida.php" class="btn btn-navcolor mt-3">Volver al formulario</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
