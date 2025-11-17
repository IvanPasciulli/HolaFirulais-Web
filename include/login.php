<?php
class Login {
    private $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "no_fts");
        if ($this->conn->connect_error) {
            die("Error de conexión: " . $this->conn->connect_error);
        }
    }

    public function login($email, $clave) {
        // Preparar consulta
        $stmt = $this->conn->prepare("SELECT * FROM usuarios WHERE email=?");
        if (!$stmt) {
            die("Error en consulta SQL: " . $this->conn->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = $resultado->fetch_assoc();
        $stmt->close();

     // $clave viene del POST, $datos['clave'] viene de la DB (SHA2(...,256) -> 64 hex chars)
        if ($datos) {
            // calcular SHA-256 del password ingresado
            $hash_ingresado = hash('sha256', $clave);

            // comparar de forma segura
            if (hash_equals($datos['clave'], $hash_ingresado)) {
                return $datos;
            }
        }
//var_dump ($datos);
        return false;

    }
}
?>
