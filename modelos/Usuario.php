<?php
require_once "Conexion.php";

class Usuario {
    private $conn;

    public function __construct() {
        //conexion a la bd
        $conexion = new Conexion();
        $this->conn = $conexion->getConexion();
    }

    // agregar usuario
    public function agregar($nombre, $email) {
        $sql = "INSERT INTO usuarios (nombre, email) VALUES (:nombre, :email)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":email", $email);
        return $stmt->execute();
    }

    //Listar usuario
    public function listar() {
        $sql = "SELECT * FROM usuarios";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}


