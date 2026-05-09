<?php 
require_once __DIR__ . '/../validacion/cargarEnv.php';

class ConexionBD {
    private mysqli $conexion;

    public function __construct() {
        $host = $_ENV['DB_HOST'];
        $user = $_ENV['DB_USER'];
        $pass = $_ENV['DB_PASS'];
        $name = $_ENV['DB_NAME'];
        $port = $_ENV['DB_PORT'];
        $this->conexion = new mysqli($host, $user, $pass, $name,$port);
        $this->conexion->set_charset('utf8mb4');
    }
    
    public function getConexion(): mysqli {
        return $this->conexion;
    }
    public function cerrar(): void {
        $this->conexion->close();
    }
}