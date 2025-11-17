<?php
session_start();
require_once('login.php');

// Validación de POST
$email = isset($_POST["email"]) ? trim($_POST["email"]) : '';
$password = isset($_POST["clave"]) ? trim($_POST["clave"]) : '';

if (!$email || !$password) {
    die('Debe enviar usuario y contraseña. <a href="../index.php">Volver</a>');
}

$login = new Login();
$datos = $login->login($email, $password);

if($datos) {
    $_SESSION["Usuario"] = $datos["email"];
    header("Location: ../vistas/admin/home.php");
    exit();
} else {
    echo 'Credenciales inválidas. <a href="vistas\admin\index.php">Intentar otra vez</a>';
}
?>
