<?php
// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "no_fts");

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Verificar que llegue el ID por GET
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Preparar y ejecutar borrado
    $sql = "DELETE FROM solicitudes WHERE id = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $stmt->close();
        $conexion->close();
        header("Location: home.php"); // Redirige al dashboard
        exit;
    } else {
        echo "Error al borrar la solicitud: " . $conexion->error;
    }
} else {
    echo "ID de solicitud no proporcionado.";
}

$conexion->close();
?>
