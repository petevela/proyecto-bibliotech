<?php
class Categoria {
    private $conn;

    public function __construct() {
        //conexion a la bd
        $conexion = new Conexion();
        $this->conn = $conexion->getConexion();
    }
    
    //listar categoria
    public function listar() {
        $sql = "SELECT * FROM categorias";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
