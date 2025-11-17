<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Se perdió mi mascota - Hola, Firulais!</title>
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

    /* --- BOT��N PRINCIPAL --- */
    .btn-adopcion {
      background-color: #ff9d2dff !important;
      color: white !important;
      border: none;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      transition: all 0.3s ease;
    }

    .btn-adopcion:hover {
      background-color: #ff7308ff !important;
      transform: scale(1.05);
      box-shadow: 0 6px 14px rgba(0,0,0,0.35);
      color: white !important;
    }

    /* --- TARJETA --- */
    .card {
      box-shadow: 0 6px 18px rgba(0,0,0,0.25);
      border: none;
      border-radius: 1rem;
    }

    /* --- CAMPOS DE FORMULARIO --- */
    .form-control, .form-select, textarea {
      border-radius: 10px;
      border: 1px solid #ccc;
      box-shadow: 0 3px 8px rgba(0,0,0,0.2);
      transition: all 0.2s ease-in-out;
    }

    .form-control:focus, .form-select:focus, textarea:focus {
      border-color: #ff9d2dff;
      box-shadow: 0 0 10px rgba(255,157,45,0.7);
      outline: none;
    }

    /* --- VISTA PREVIA DE IMAGEN --- */
    #preview {
      display: none;
      margin-top: 10px;
      max-width: 100%;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.4);
    }

    #preview-info {
      font-size: 0.9rem;
      margin-top: 5px;
      color: #555;
    }
  </style>
</head>
<body>

<?php include '..\include\navbar.php'; ?>

<div class="container py-5" style="margin-top:80px;">
  <div class="row justify-content-center">
    <div class="col-lg-8">

      <div class="card shadow border-0 rounded-4">
        <!-- Encabezado -->
        <div class="card-header text-dark text-center" style="background-color:#ff9d2dff;">
          <h3 class="mb-0">Se perdió mi mascota</h3>
          <small>Completá los datos de tu mascota para ayudar a que vuelva a casa 🏠</small>
        </div>

        <div class="card-body p-4">
          
          <form action="procesar_perdida.php" method="POST" enctype="multipart/form-data" id="formPerdida">

            <!-- Nombre del due?o -->
            <div class="mb-3">
              <label for="nombre" class="form-label">Tu Nombre y Apellido</label>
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
              <input type="tel" class="form-control" id="telefono" name="telefono" pattern="[0-9]{10,15}" placeholder="Ej: 1123456789" required>
            </div>

            <!-- Datos de la mascota -->
            <h5 class="mt-4">Datos de la Mascota</h5>

            <div class="mb-3">
              <label for="nombre_mascota" class="form-label">Nombre de la Mascota</label>
              <input type="text" class="form-control" id="nombre_mascota" name="nombre_mascota" required>
            </div>

            <div class="mb-3">
              <label for="tipo" class="form-label">Tipo de Mascota</label>
              <select class="form-select" id="tipo" name="tipo" required>
                <option value="">Seleccionar...</option>
                <option value="Perro">Perro</option>
                <option value="Gato">Gato</option>
              </select>
            </div>

            <div class="mb-3">
              <label for="descripcion" class="form-label">Descripción de la Mascota</label>
              <textarea class="form-control" id="descripcion" name="descripcion" rows="4" placeholder="Contanos su carácter, tamaño, color, lugar donde se perdió, etc." required></textarea>
            </div>

            <!-- FOTO -->
            <div class="mb-3">
              <label for="imagen" class="form-label">Foto de la Mascota</label>
              <input type="file" class="form-control" id="imagen" name="imagen" accept=".jpg,.jpeg" required>
              <div class="form-text">Solo se permiten archivos JPG o JPEG</div>
              <img id="preview" alt="Vista previa de la mascota" class="mt-2 rounded-3">
              <div id="preview-info"></div>
            </div>

            <!-- Botón -->
            <div class="text-center">
              <button type="submit" class="btn btn-adopcion px-4">
                Publicar pérdida
              </button>
            </div>

          </form>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
  const fileInput = document.getElementById('imagen');
  const preview = document.getElementById('preview');
  const previewInfo = document.getElementById('preview-info');

  fileInput.addEventListener('change', async function () {
    const file = this.files[0];
    if (!file) {
      preview.style.display = 'none';
      previewInfo.textContent = '';
      return;
    }

    const allowedExtensions = ['jpg', 'jpeg'];
    const fileExtension = file.name.split('.').pop().toLowerCase();
    const fileSizeMB = file.size / (1024 * 1024);

    if (!allowedExtensions.includes(fileExtension)) {
      alert('Solo se permiten imágenes en formato JPG o JPEG.');
      this.value = '';
      preview.style.display = 'none';
      previewInfo.textContent = '';
      return;
    }

    let finalFile = file;
    if (fileSizeMB > 2) {
      alert('La imagen supera los 2 MB. Se comprimirá y reducirá automáticamente.');
      finalFile = await compressImage(file, 0.7, 1280);
      replaceFileInput(fileInput, finalFile);
    }

    showPreview(finalFile);
  });

  function showPreview(file) {
    const reader = new FileReader();
    reader.onload = function (e) {
      preview.src = e.target.result;
      preview.style.display = 'block';
      const sizeKB = (file.size / 1024).toFixed(1);
      previewInfo.textContent = `Tama?o final: ${sizeKB} KB`;
    };
    reader.readAsDataURL(file);
  }

  function compressImage(file, quality = 0.8, maxWidth = 1280) {
    return new Promise((resolve) => {
      const img = new Image();
      const reader = new FileReader();

      reader.onload = function (event) {
        img.src = event.target.result;
      };

      img.onload = function () {
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');

        let width = img.width;
        let height = img.height;

        if (width > maxWidth) {
          const scale = maxWidth / width;
          width = maxWidth;
          height = height * scale;
        }

        canvas.width = width;
        canvas.height = height;
        ctx.drawImage(img, 0, 0, width, height);

        canvas.toBlob(
          (blob) => {
            const compressedFile = new File([blob], file.name, {
              type: 'image/jpeg',
              lastModified: Date.now(),
            });
            resolve(compressedFile);
          },
          'image/jpeg',
          quality
        );
      };

      reader.readAsDataURL(file);
    });
  }

  function replaceFileInput(input, newFile) {
    const dataTransfer = new DataTransfer();
    dataTransfer.items.add(newFile);
    input.files = dataTransfer.files;
  }
</script>

</body>
</html>
