<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id_evento"])) {
    $id_evento = intval($_POST["id_evento"]);

    $conexion = new mysqli("localhost", "root", "", "no_fts");
    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    $sql = "DELETE FROM eventos WHERE id = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_evento);
    $stmt->execute();
    $stmt->close();
    $conexion->close();

    header("Location: eventos_proximos.php"); // Redirige de vuelta a la lista de eventos
    exit;
}
?>
