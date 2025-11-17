<?php
// ==== CONEXI��N A LA BASE DE DATOS ====
$host = "localhost";
$user = "root";
$password = "";
$dbname = "no_fts";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Conexi��n fallida: " . $conn->connect_error);
}

// ==== OBTENER TODOS LOS EVENTOS ORDENADOS POR FECHA ASC ====
$sql = "SELECT e.id, e.titulo, e.contenido, e.fecha_evento
        FROM eventos e
        ORDER BY e.fecha_evento ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Eventos - Hola, Firulais!</title>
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

    /* 🔸 Mismo estilo de botón Adoptar que el index.php */
    .btn-adopcion {
      background-color: #ff7308ff !important;
      color: white !important;
    }
    .btn-adopcion:hover {
      background-color: #ff9d2dff !important;
      color: #000 !important;
    }

    footer { background-color: #90A540 !important; color: #fff !important; }
  </style>
</head>
<body>

<?php include '..\include\navbar.php'; ?>

<div class="container py-5" style="margin-top: 80px;">
  <h2 class="text-center mb-4">📅 Proximos eventos</h2>

  <div class="row">
    <?php
    if ($result->num_rows > 0):
        while($row = $result->fetch_assoc()):
    ?>
      <div class="col-md-6 col-lg-4 mb-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($row['titulo']) ?></h5>
            <p class="card-date"><strong>Fecha del evento:</strong> <?= htmlspecialchars($row['fecha_evento']) ?></p>
            <p class="card-text"><?= nl2br(htmlspecialchars($row['contenido'])) ?></p>
          </div>
        </div>
      </div>
    <?php
        endwhile;
    else:
        echo "<p class='text-center'>No hay eventos disponibles en este momento.</p>";
    endif;

    $conn->close();
    ?>
  </div>
</div>

<?php include '..\include\footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
