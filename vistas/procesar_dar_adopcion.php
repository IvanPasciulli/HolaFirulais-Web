<?php
// ==== CONEXIÓN A LA BASE DE DATOS ====
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "no_fts";

$conn = new mysqli($servername, $username, $password, $database);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// ==== CAPTURAR DATOS DEL FORMULARIO ====
$nombre_contacto   = $_POST['nombre'];
$email_contacto    = $_POST['email'];
$telefono_contacto = $_POST['telefono'];
$nombre_mascota    = $_POST['nombre_mascota'];
$tipo              = trim($_POST['tipo']); // eliminar espacios
$descripcion       = $_POST['descripcion'];

// ==== VALIDAR TIPO DE MASCOTA ====
$tipo = ucfirst(strtolower($tipo)); // Asegurar "Perro" o "Gato"
$tipos_permitidos = ['Perro', 'Gato'];
if (!in_array($tipo, $tipos_permitidos)) {
    die("Tipo de mascota no válido.");
}

// ==== OBTENER ID DEL TIPO ====
$sqlTipo = "SELECT id_tipo FROM tipos WHERE nombre_tipo = ?";
$stmtTipo = $conn->prepare($sqlTipo);
$stmtTipo->bind_param("s", $tipo);
$stmtTipo->execute();
$resTipo = $stmtTipo->get_result();

if ($resTipo->num_rows === 0) {
    die("Tipo de mascota no válido (no existe en la base de datos).");
}
$id_tipo = $resTipo->fetch_assoc()['id_tipo'];

// ==== MANEJO DE LA IMAGEN ====
$nombre_imagen = null;

if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
    $carpeta_destino = "../img/";
    $nombre_archivo = basename($_FILES['imagen']['name']);
    $extension = strtolower(pathinfo($nombre_archivo, PATHINFO_EXTENSION));

    // Validar tipo de archivo (solo imágenes)
    $permitidos = ['jpg', 'jpeg', 'png', 'gif'];
    if (in_array($extension, $permitidos)) {
        // Crear nombre único para evitar conflictos
        $nombre_imagen = uniqid("mascota_") . "." . $extension;
        $ruta_destino = $carpeta_destino . $nombre_imagen;

        if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_destino)) {
            $nombre_imagen = null; // Si falla la subida, no se guarda nombre
        }
    }
}

// ==== INSERTAR LA SOLICITUD ====
// Estado = 2 ("Adopción")
// Fase = 1 ("Pendiente")
$sql = "INSERT INTO solicitudes 
(nombre_mascota, descripcion, nombre_contacto, telefono_contacto, email_contacto, id_tipo, id_estado, id_fase, imagen)
VALUES (?, ?, ?, ?, ?, ?, 2, 1, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "sssssis",
    $nombre_mascota,
    $descripcion,
    $nombre_contacto,
    $telefono_contacto,
    $email_contacto,
    $id_tipo,
    $nombre_imagen
);

$exito = $stmt->execute();
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Publicación de Mascota</title>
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
    .dog-card img {
      height: 200px;
      object-fit: cover;
      border-radius: 10px;
    }
    .bg-custom { background-color: #90A540 !important; }

    /* BOTONES "VOLVER" con detalles visuales */
    .btn-volver {
      background-color: #90A540 !important; /* mantiene el verde original */
      color: #fff !important;
      border: none;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      padding: 10px 25px;
      font-size: 1rem;
      transition: all 0.3s ease;
    }

    .btn-volver:hover {
      background-color: #7d9138 !important; /* verde más oscuro al pasar el mouse */
      transform: scale(1.05);
      box-shadow: 0 6px 14px rgba(0,0,0,0.35);
      color: #fff !important;
    }
</style>

</head>
<body>

  <!-- Navbar -->
<?php include '../include/navbar.php'; ?>

<div class="container py-5" style="margin-top: 80px;">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow-sm p-4 text-center">
        <?php if ($exito): ?>
          <h2>🎉 ¡Tu mascota fue publicada con éxito!</h2>
          <p class="lead">Gracias por confiar en Hola, Firulais!🐾</p>
          
          <a href="../index.php" class="btn btn-volver mt-3">Volver al inicio</a>
        <?php else: ?>
          <h2>⚠️ Ocurrió un error</h2>
          <p>No se pudo guardar la información. Intentalo de nuevo.</p>
          <a href="daradopcion.php" class="btn btn-volver mt-3">Volver al formulario</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

</body>
</html>
