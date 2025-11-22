<?php

require_once __DIR__ . '/../assets/config/env.php';

class Conexion {
    private $host;
    private $usuario;
    private $password;
    private $db;

    public function __construct()
    {
        $this->host = getenv('DB_HOST');
        $this->usuario = getenv('DB_USER');
        $this->password = getenv('DB_PASS');
        $this->db = getenv('DB_NAME');
    }

    public function conectar() {
        $conexion = new mysqli($this -> host, $this -> usuario, $this -> password, $this -> db);

        if ($conexion->connect_error) {
            die("Error de conexion: " . $conexion -> connect_error);
        }
        return $conexion;
    }

}

?>