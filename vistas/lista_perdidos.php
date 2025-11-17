<?php
// Configuración de la base de datos
$host = "localhost";
$user = "root";
$password = "";
$dbname = "no_fts";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
  die("Conexión fallida: " . $conn->connect_error);
}

// Consulta para obtener mascotas perdidas aprobadas
$sql = "SELECT 
          s.id,
          s.nombre_mascota,
          s.descripcion,
          s.nombre_contacto,
          s.telefono_contacto,
          s.email_contacto,
          s.imagen,
          t.nombre_tipo
        FROM solicitudes s
        JOIN tipos t ON s.id_tipo = t.id_tipo
        JOIN estado e ON s.id_estado = e.id_estado
        JOIN fase f ON s.id_fase = f.id_fase
        WHERE e.nombre_estado = 'Perdido' AND f.nombre_fase = 'Aprobada'
        ORDER BY s.fecha_creacion DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mascotas Perdidas - Hola, Firulais!</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    html {
      scroll-behavior: smooth;
    }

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

    .bg-custom {
      background-color: #90A540 !important;
    }

    .btn-adopcion {
      background-color: #FFA500 !important;
      color: white !important;
    }
    .btn-adopcion:hover {
      background-color: #e69500 !important;
      color: white !important;
    }

    /* Estilo para vista previa */
    #preview {
      display: none;
      margin-top: 10px;
      max-width: 100%;
      border-radius: 10px;
      box-shadow: 0 0 5px rgba(0,0,0,0.3);
    }
  </style>
</head>
<body>

<?php include '..\include\navbar.php'; ?>

<!-- Contenido principal -->
<div class="container py-5" style="margin-top: 80px;">
  <h2 class="text-center mb-4">Mascotas Perdidas 😿</h2>

  <div class="row">
    <?php
    if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
        $img_path = !empty($row['imagen']) && file_exists("../img/".$row['imagen']) 
                    ? "../img/".$row['imagen'] 
                    : "../img/perrito.jpg";
    ?>
      <div class="col-md-6 col-lg-4 mb-4">
        <div class="card dog-card shadow-sm h-100">
          <img src="<?= htmlspecialchars($img_path) ?>" alt="Imagen de <?= htmlspecialchars($row['nombre_mascota']) ?>">
          <div class="card-body text-center">
            <h5 class="card-title text-danger">
              <?= htmlspecialchars($row["nombre_mascota"]) ?>
              <span class="badge bg-secondary"><?= htmlspecialchars($row["nombre_tipo"]) ?></span>
            </h5>
            <p class="card-text"><?= nl2br(htmlspecialchars($row["descripcion"])) ?></p>
          </div>
          <div class="card-footer bg-light text-center">
            <p class="mb-1"><strong>Contacto:</strong> <?= htmlspecialchars($row["nombre_contacto"]) ?></p>
            <p class="mb-1"><strong>Tel:</strong> <?= htmlspecialchars($row["telefono_contacto"]) ?></p>
            <?php if (!empty($row["email_contacto"])): ?>
              <p class="mb-0"><strong>Email:</strong> <?= htmlspecialchars($row["email_contacto"]) ?></p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php
      }
    } else {
      echo "<p class='text-center'>No hay mascotas perdidas en este momento.</p>";
    }

    $conn->close();
    ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include '..\include\footer.php'; ?>

</body>
</html>
