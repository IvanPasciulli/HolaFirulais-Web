<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Hola, Firulais!</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('https://placedog.net/1200/800') no-repeat center center fixed;
      background-size: cover;
    }
    .login-container {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      backdrop-filter: blur(4px);
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }
    .logo img {
      width: 100px;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

<div class="login-container">
  <div class="card p-4 col-md-4">
    <div class="text-center logo">
      <img src="https://cdn-icons-png.flaticon.com/512/616/616408.png" alt="Hola, Firulais!">
      <h4 class="fw-bold">Panel de Administración</h4>
    </div>
<form action="include/procesar.php" method="post">
  <div class="mb-3">
    <label for="email" class="form-label">Usuario</label>
    <input type="email" class="form-control" id="email" name="email" placeholder="admin@HolaFirulais.org" required>
  </div>
  <div class="mb-3">
    <label for="password" class="form-label">Contraseña</label>
    <input type="password" class="form-control" id="password" name="clave" placeholder="********" required>
  </div>
  <button type="submit" class="btn btn-success w-100">Ingresar</button>
</form>

    <div class="text-center mt-3">
      <small class="text-muted">Acceso exclusivo para administradores</small>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
