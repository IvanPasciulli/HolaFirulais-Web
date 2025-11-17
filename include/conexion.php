<?php
class conexion {
            private $host="localhost";
            private $user="root";
            private $pass="";
            private $db="no_fts";
            private $conexion;

                        public function __construct()
                        {
                            $this->conexion = new mysqli($this->host,$this->user,$this->pass,$this->db);
                            
                            if($this->conexion->connect_error)
                            {
                                die("Error en la conexion: ".$this->conexion->connect_error);
                            }
                        
                        }
                        public function getConexion()
                        {
                            return $this->conexion;
                        }
                        public function cerrar()
                        {
                            $this->conexion->close();
                        }
    }
?>