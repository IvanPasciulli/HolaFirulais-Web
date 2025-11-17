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

if (isset($_POST['id_solicitud']) && isset($_POST['accion'])) {
    $id_solicitud = intval($_POST['id_solicitud']);
    $accion = $_POST['accion'];

    // Primero obtenemos el id del adoptante asociado a esta solicitud
    $query = "SELECT id_adoptante FROM solicitudes_adoptantes WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_solicitud);
    $stmt->execute();
    $result = $stmt->get_result();
    $id_adoptante = null;

    if ($row = $result->fetch_assoc()) {
        $id_adoptante = $row['id_adoptante'];
    }
    $stmt->close();

    if ($accion === "aprobar") {
        // 1️⃣ Borrar relación de solicitud-adoptante
        $stmt1 = $conn->prepare("DELETE FROM solicitudes_adoptantes WHERE id = ?");
        $stmt1->bind_param("i", $id_solicitud);
        $stmt1->execute();
        $stmt1->close();

        // 2️⃣ Borrar la mascota (solicitud principal)
        $stmt2 = $conn->prepare("DELETE FROM solicitudes WHERE id = ?");
        $stmt2->bind_param("i", $id_solicitud);
        $stmt2->execute();
        $stmt2->close();

        // 3️⃣ Borrar datos del adoptante asociado (si existía)
        if ($id_adoptante !== null) {
            $stmt3 = $conn->prepare("DELETE FROM adoptantes WHERE id = ?");
            $stmt3->bind_param("i", $id_adoptante);
            $stmt3->execute();
            $stmt3->close();
        }

        header("Location: solicitudes.php");
        exit;

    } elseif ($accion === "rechazar") {
        // 1️⃣ Borrar solo la solicitud-adoptante
        $stmt1 = $conn->prepare("DELETE FROM solicitudes_adoptantes WHERE id = ?");
        $stmt1->bind_param("i", $id_solicitud);
        $stmt1->execute();
        $stmt1->close();

        // 2️⃣ Borrar los datos del adoptante asociado
        if ($id_adoptante !== null) {
            $stmt2 = $conn->prepare("DELETE FROM adoptantes WHERE id = ?");
            $stmt2->bind_param("i", $id_adoptante);
            $stmt2->execute();
            $stmt2->close();
        }

        header("Location: solicitudes.php");
        exit;
    }
}

$conn->close();
?>
