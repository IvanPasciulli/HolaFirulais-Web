<?php
// conectar a la base de datos
$conexion = new mysqli("localhost", "root", "", "no_fts");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Traer todos los usuarios
$sql = "SELECT id, clave FROM usuarios";
$result = $conexion->query($sql);

if ($result->num_rows > 0) {
    while ($fila = $result->fetch_assoc()) {
        $id = $fila['id'];
        $clave_plain = $fila['clave'];

        // Generar hash
        $clave_hash = password_hash($clave_plain, PASSWORD_DEFAULT);

        // Actualizar la contraseña en la base de datos
        $update = $conexion->prepare("UPDATE usuarios SET clave=? WHERE id=?");
        $update->bind_param("si", $clave_hash, $id);
        $update->execute();
        $update->close();

        echo "Contraseña del usuario ID $id hasheada correctamente.<br>";
    }
} else {
    echo "No se encontraron usuarios en la base de datos.";
}

$conexion->close();
?>
