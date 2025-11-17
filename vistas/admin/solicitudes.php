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

// ==== OBTENER MASCOTAS APROBADAS CON SOLICITUDES ====
$sql = "SELECT 
            s.id AS id_mascota,
            s.nombre_mascota,
            s.descripcion,
            s.imagen,
            t.nombre_tipo,
            e.nombre_estado,
            f.nombre_fase,
            s.nombre_contacto,
            s.email_contacto,
            s.telefono_contacto,
            sa.id AS id_solicitud_adoptante,
            a.id AS id_adoptante,
            a.nombre AS nombre_adoptante,
            a.email AS email_adoptante,
            a.telefono AS telefono_adoptante,
            exp.nombre_exp,
            a.descripcion AS motivo
        FROM solicitudes s
        JOIN tipos t ON s.id_tipo = t.id_tipo
        JOIN estado e ON s.id_estado = e.id_estado
        JOIN fase f ON s.id_fase = f.id_fase
        JOIN solicitudes_adoptantes sa ON sa.id_solicitud = s.id
        JOIN adoptantes a ON sa.id_adoptante = a.id
        LEFT JOIN experiencia exp ON a.id_exp = exp.id_exp
        WHERE e.nombre_estado = 'Adopcion'
          AND f.nombre_fase = 'Aprobada'
        ORDER BY s.id DESC, sa.id ASC";

$result = $conn->query($sql);
if (!$result) {
    die("Error en la consulta: " . $conn->error);
}

// ==== ORGANIZAR LOS DATOS POR MASCOTA ====
$mascotas = [];
while ($row = $result->fetch_assoc()) {
    $id = $row['id_mascota'];
    if (!isset($mascotas[$id])) {
        $mascotas[$id] = [
            'id' => $id,
            'nombre_mascota' => $row['nombre_mascota'],
            'descripcion' => $row['descripcion'],
            'imagen' => $row['imagen'],
            'tipo' => $row['nombre_tipo'],
            'estado' => $row['nombre_estado'],
            'fase' => $row['nombre_fase'],
            'nombre_contacto' => $row['nombre_contacto'],
            'email_contacto' => $row['email_contacto'],
            'telefono_contacto' => $row['telefono_contacto'],
            'solicitudes' => []
        ];
    }

    if ($row['id_solicitud_adoptante']) {
        $mascotas[$id]['solicitudes'][] = [
            'id_solicitud' => $row['id_solicitud_adoptante'],
            'id_adoptante' => $row['id_adoptante'],
            'nombre' => $row['nombre_adoptante'],
            'email' => $row['email_adoptante'],
            'telefono' => $row['telefono_adoptante'],
            'exp' => $row['nombre_exp'],
            'motivo' => $row['motivo'] ?? 'No proporcionado'
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Solicitudes de Adopción - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: Arial, sans-serif; background-color: #f8f9fa; }
.sidebar { height: 100vh; background: #90a540; color: white; padding-top: 1rem; }
.sidebar a { color: white; text-decoration: none; display: block; padding: 10px; }
.sidebar a:hover { background: #7c8936; border-radius: 5px; }

.card { border-radius: 12px; }
.btn-adopcion { background-color: #FFA500 !important; color: white !important; }
.btn-adopcion:hover { background-color: #e69500 !important; color: white !important; }
.btn-perdida { background-color: #AEDFF7 !important; color: #333 !important; }
.btn-perdida:hover { background-color: #90cde9 !important; color: #000 !important; }

.card-body { display: flex; flex-direction: column; }
.mt-auto { margin-top: auto; }
.card-img-top { object-fit: cover; height: 250px; }
.modal-img { max-height: 300px; object-fit: cover; display: block; margin: auto; }
</style>
</head>
<body>

<?php include '../../include/sidebar.php'; ?>

<div class="main-content col-md-10 p-4">
  <h2 class="mb-4 text-center">📋 Solicitudes de Adopción</h2>

  <?php if (!empty($mascotas)): ?>
    <div class="row g-4">
      <?php foreach ($mascotas as $m): ?>
        <div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex">
          <div class="card shadow-sm w-100 d-flex flex-column">
            <?php 
            $img_path = !empty($m['imagen']) && file_exists("../../img/".$m['imagen']) 
                ? "../../img/".$m['imagen'] 
                : "../../img/perrito.jpg"; 
            ?>
            <img src="<?= htmlspecialchars($img_path) ?>" class="card-img-top" alt="Mascota">

            <div class="card-body">
              <h5 class="card-title text-truncate" title="<?= htmlspecialchars($m['nombre_mascota']) ?>">🐾 <?= htmlspecialchars($m['nombre_mascota']) ?> (<?= htmlspecialchars($m['tipo']) ?>)</h5>
              <p class="mb-1 text-truncate"><strong>Dueño:</strong> <?= htmlspecialchars($m['nombre_contacto'] ?? 'N/A') ?></p>
              <p class="mb-1 text-truncate"><strong>Email:</strong> <a href="mailto:<?= htmlspecialchars($m['email_contacto'] ?? '') ?>"><?= htmlspecialchars($m['email_contacto'] ?? 'N/A') ?></a></p>
              <p class="mb-3 text-truncate"><strong>Teléfono:</strong> <a href="tel:<?= htmlspecialchars($m['telefono_contacto'] ?? '') ?>"><?= htmlspecialchars($m['telefono_contacto'] ?? 'N/A') ?></a></p>

              <div class="mt-auto">
                <button class="btn btn-adopcion w-100" data-bs-toggle="modal" data-bs-target="#modal<?= $m['id'] ?>">
                  Ver solicitudes
                </button>
              </div>
            </div>
          </div>

          <!-- Modal de la mascota -->
          <div class="modal fade" id="modal<?= $m['id'] ?>" tabindex="-1" aria-labelledby="modalLabel<?= $m['id'] ?>" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-body">
                  <img src="<?= htmlspecialchars($img_path) ?>" alt="Mascota" class="modal-img mb-2">
                  <p><strong>Tipo:</strong> <?= htmlspecialchars($m['tipo']) ?></p>
                  <p><strong>Descripción:</strong> <?= nl2br(htmlspecialchars($m['descripcion'])) ?></p>
                  <p><strong>Dueño actual:</strong> <?= htmlspecialchars($m['nombre_contacto'] ?? 'N/A') ?></p>
                  <p><strong>Email:</strong> <a href="mailto:<?= htmlspecialchars($m['email_contacto'] ?? '') ?>"><?= htmlspecialchars($m['email_contacto'] ?? 'N/A') ?></a></p>
                  <p><strong>Teléfono:</strong> <a href="tel:<?= htmlspecialchars($m['telefono_contacto'] ?? '') ?>"><?= htmlspecialchars($m['telefono_contacto'] ?? 'N/A') ?></a></p>
                  <hr>
                  <h6>👤 Solicitantes</h6>
                  <?php foreach ($m['solicitudes'] as $s): ?>
                    <div class="border rounded p-2 mb-2">
                      <p><strong>Nombre:</strong> <?= htmlspecialchars($s['nombre']) ?></p>
                      <p><strong>Email:</strong> <a href="mailto:<?= htmlspecialchars($s['email']) ?>"><?= htmlspecialchars($s['email']) ?></a></p>
                      <p><strong>Teléfono:</strong> <a href="tel:<?= htmlspecialchars($s['telefono']) ?>"><?= htmlspecialchars($s['telefono']) ?></a></p>
                      <p><strong>Experiencia:</strong> <?= htmlspecialchars($s['exp']) ?></p>
                      <p><strong>Motivo:</strong> <?= nl2br(htmlspecialchars($s['motivo'])) ?></p>

                      <form action="procesar_solicitud.php" method="POST" class="d-inline me-1">
                        <input type="hidden" name="id_solicitud" value="<?= $m['id'] ?>">
                        <input type="hidden" name="accion" value="aprobar">
                        <button type="submit" class="btn btn-success btn-sm">✅ Aprobar</button>
                      </form>
                      <form action="procesar_solicitud.php" method="POST" class="d-inline ms-1">
                        <input type="hidden" name="id_solicitud" value="<?= $s['id_solicitud'] ?>">
                        <input type="hidden" name="accion" value="rechazar">
                        <button type="submit" class="btn btn-danger btn-sm">❌ Rechazar</button>
                      </form>
                    </div>
                  <?php endforeach; ?>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-perdida" data-bs-dismiss="modal">Cerrar</button>
                </div>
              </div>
            </div>
          </div>
          <!-- Fin modal -->

        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="alert alert-info text-center">
      No hay mascotas aprobadas con solicitudes de adopción.
    </div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
