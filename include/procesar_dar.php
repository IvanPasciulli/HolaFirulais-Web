<?php
// ==== CONFIGURACIÓN DE LA CONEXIÓN ====
$servername = "localhost";   // Cambiá si tu servidor no es local
$username   = "root";        // Usuario de MySQL
$password   = "";            // Contraseña de MySQL
$database   = "sript.sql";     // Nombre de tu base de datos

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
$tipo              = $_POST['tipo'];  // "Perro" o "Gato"
$descripcion       = $_POST['descripcion'];

// ==== OBTENER ID DEL TIPO (Perro/Gato) ====
$sqlTipo = "SELECT id_tipo FROM tipos WHERE nombre_tipo = ?";
$stmtTipo = $conn->prepare($sqlTipo);
$stmtTipo->bind_param("s", $tipo);
$stmtTipo->execute();
$resultTipo = $stmtTipo->get_result();

if ($resultTipo->num_rows > 0) {
    $row = $resultTipo->fetch_assoc();
    $id_tipo = $row['id_tipo'];
} else {
    die("Tipo de mascota no válido.");
}

// ==== INSERTAR EN TABLA solicitudes ====
// id_estado = 2 → "Adopción"
// id_fase   = 1 → "Pendiente"

$sql = "INSERT INTO solicitudes 
(nombre_mascota, descripcion, nombre_contacto, telefono_contacto, email_contacto, id_tipo, id_estado, id_fase)
VALUES (?, ?, ?, ?, ?, ?, 2, 1)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "sssssi",
    $nombre_mascota,
    $descripcion,
    $nombre_contacto,
    $telefono_contacto,
    $email_contacto,
    $id_tipo
);

if ($stmt->execute()) {
    echo "<h2>Mascota publicada con éxito 🐾</h2>";
    echo "<p><a href='index.html'>Volver al inicio</a></p>";
} else {
    echo "Error al publicar: " . $stmt->error;
}

$conn->close();
?>
