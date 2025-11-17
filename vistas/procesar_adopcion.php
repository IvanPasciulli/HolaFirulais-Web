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
$nombre       = $_POST['nombre'] ?? '';
$email        = $_POST['email'] ?? '';
$telefono     = $_POST['telefono'] ?? '';
$exp_form     = $_POST['experiencia'] ?? ''; // "Alta" o "Baja"
$mensaje      = $_POST['mensaje'] ?? '';      // <-- Aquí está el motivo
$id_solicitud = intval($_POST['id_solicitud'] ?? 0);

// ==== VALIDAR DATOS BÁSICOS ====
if (!$nombre || !$email || !$telefono || !$exp_form || !$id_solicitud) {
    die("Error: Faltan datos obligatorios.");
}

// ==== MAPEAR EXPERIENCIA ====
$exp_form = ucfirst(strtolower(trim($exp_form)));
if (!in_array($exp_form, ['Alta', 'Baja'])) {
    die("Error: valor de experiencia inválido.");
}

// ==== OBTENER id_exp DESDE EXPERIENCIA ====
$stmtExp = $conn->prepare("SELECT id_exp FROM experiencia WHERE nombre_exp = ?");
$stmtExp->bind_param("s", $exp_form);
$stmtExp->execute();
$resultExp = $stmtExp->get_result();
if ($resultExp->num_rows === 0) {
    $stmtExp->close();
    $stmtInsExp = $conn->prepare("INSERT INTO experiencia (nombre_exp) VALUES (?)");
    $stmtInsExp->bind_param("s", $exp_form);
    $stmtInsExp->execute();
    $id_exp = $stmtInsExp->insert_id;
    $stmtInsExp->close();
} else {
    $id_exp = $resultExp->fetch_assoc()['id_exp'];
    $stmtExp->close();
}

// ==== VERIFICAR SI EL ADOPTANTE YA EXISTE ====
$stmt = $conn->prepare("SELECT id FROM adoptantes WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($id_adoptante);
if (!$stmt->fetch()) {
    // No existe, lo insertamos con descripcion
    $stmt->close();
    $stmtIns = $conn->prepare("INSERT INTO adoptantes (nombre, telefono, email, descripcion, id_exp) VALUES (?, ?, ?, ?, ?)");
    $stmtIns->bind_param("ssssi", $nombre, $telefono, $email, $mensaje, $id_exp); // <-- guardamos mensaje en descripcion
    $stmtIns->execute();
    $id_adoptante = $stmtIns->insert_id;
    $stmtIns->close();
} else {
    $stmt->close();
}

// ==== INSERTAR EN TABLA INTERMEDIA ====
$stmt = $conn->prepare("INSERT INTO solicitudes_adoptantes (id_solicitud, id_adoptante, fecha_solicitud) VALUES (?, ?, NOW())");
$stmt->bind_param("ii", $id_solicitud, $id_adoptante);
$exito = $stmt->execute();
$stmt->close();

$conn->close();
?>


<!-- ==== RESPUESTA HTML ==== -->
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Adopción Enviada - Hola, Firulais!</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  html { scroll-behavior: smooth; }
  .bg-custom { background-color: #90A540 !important; }

  /* BOTÓN "Volver" con detalles visuales */
  .btn-navcolor {
    background-color: #90A540 !important; /* verde original */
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
          <h2>🐶 ¡Solicitud enviada con éxito!</h2>
          <p class="lead">Nos contactaremos pronto con vos 💚</p>
          <a href="../index.php" class="btn btn-navcolor mt-3">Volver al inicio</a>
        <?php else: ?>
          <h2>⚠️ Error al enviar la solicitud</h2>
          <p>Por favor, intentá más tarde.</p>
          <a href="daradopcion.php" class="btn btn-navcolor mt-3">Volver al formulario</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
