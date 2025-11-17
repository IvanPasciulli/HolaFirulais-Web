<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Formulario de Adopción - ONG Patitas Felices</title>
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

    /* --- Sombras marcadas --- */
    .card {
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
      border: none;
    }

    .form-control, .form-select, textarea {
      border-radius: 8px;
      box-shadow: 0 3px 6px rgba(0,0,0,0.15);
      transition: box-shadow 0.3s ease, transform 0.2s ease;
    }

    .form-control:focus, .form-select:focus, textarea:focus {
      box-shadow: 0 4px 10px rgba(0,0,0,0.25);
      transform: scale(1.01);
      border-color: #ff9d2dff;
    }

    /* --- Botón animado con sombra hacia abajo --- */
    .btn-adopcion {
      background-color: #ff9d2dff !important;
      color: black !important;
      font-weight: 500;
      transition: all 0.3s ease;
      border-radius: 8px;
      box-shadow: 0 6px 10px rgba(0,0,0,0.25); /* sombra más visible hacia abajo */
    }

    .btn-adopcion:hover {
      background-color: #ff8500ff !important;
      color: black !important;
      transform: translateY(-2px);
      box-shadow: 0 8px 14px rgba(0,0,0,0.3);
    }

    .btn-adopcion:active {
      background-color: #ff7308ff !important; /* tono más oscuro al presionar */
      transform: translateY(1px);
      box-shadow: 0 3px 6px rgba(0,0,0,0.25);
    }
  </style>
</head>
<body>

<?php include '..\include\navbar.php'; ?>

  <div class="container py-5" style="margin-top:80px;">
    <div class="row justify-content-center">
      <div class="col-lg-8">

        <div class="card shadow border-0 rounded-4">
          <div class="card-header text-black text-center" style="background-color: #ff9d2dff;">
            <h3 class="mb-0">Formulario de Adopción</h3>
            <small>Completá tus datos para adoptar un amigo ❣</small>
          </div>
          <div class="card-body p-4">
            
            <form action="procesar_adopcion.php" method="POST">

              <input type="hidden" name="id_solicitud" value="<?= $_GET['id'] ?? '' ?>">

              <!-- Nombre -->
              <div class="mb-3">
                <label for="nombre" class="form-label">Nombre y Apellido</label>
                <input type="text" class="form-control" id="nombre" name="nombre" required>
              </div>

              <!-- Email -->
              <div class="mb-3">
                <label for="email" class="form-label">Correo Electrónico</label>
                <input type="email" class="form-control" id="email" name="email" required>
              </div>

              <!-- Teléfono -->
              <div class="mb-3">
                <label for="telefono" class="form-label">Teléfono</label>
                <input type="text" class="form-control" id="telefono" name="telefono" required>
              </div>

              <!-- Experiencia -->
              <div class="mb-3">
                <label class="form-label">¿Tenés experiencia cuidando mascotas?</label>
                <select class="form-select" name="experiencia" required>
                  <option value="">Seleccionar...</option>
                  <option value="Alta">Sí, tengo experiencia</option>
                  <option value="Baja">No, sería mi primera vez</option>
                </select>
              </div>

              <!-- Mensaje -->
              <div class="mb-3">
                <label for="mensaje" class="form-label">¿Por qué querés adoptar?</label>
                <textarea class="form-control" id="mensaje" name="mensaje" rows="4" required></textarea>
              </div>

              <!-- Botón -->
              <div class="text-center">
                <button type="submit" class="btn btn-adopcion px-4">
                  Enviar Solicitud
                </button>
              </div>

            </form>
          </div>
        </div>

      </div>
    </div>
  </div>

</body>
</html>
