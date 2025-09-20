<?php
class Autor {
    private $conn;

    public function __construct() {
        //conexion a la bd
        $conexion = new Conexion();
        $this->conn = $conexion->getConexion();
    }
    
    //listar autor
    public function listar() {
        $sql = "SELECT * FROM autores";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
