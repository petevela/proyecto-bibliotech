<?php
require_once "Conexion.php";

class Prestamo {
    private $conn;

    public function __construct() {
        //conexion a la bd
        $conexion = new Conexion();
        $this->conn = $conexion->getConexion();
    }

    // Registrar prestamo
    public function registrar($libro_id, $usuario_id) {
        $sql = "INSERT INTO prestamos (libro_id, usuario_id, fecha_prestamo) 
                VALUES (:libro, :usuario, CURDATE())";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":libro", $libro_id);
        $stmt->bindParam(":usuario", $usuario_id);
        $ok = $stmt->execute();

        if ($ok) {
            // Cambiar estado del libro a NO disponible
            $sql2 = "UPDATE libros SET disponible = 0 WHERE id = :id";
            $stmt2 = $this->conn->prepare($sql2);
            $stmt2->bindParam(":id", $libro_id);
            $stmt2->execute();
        }
        return $ok;
    }

    // Registrar devolucion
    public function devolver($prestamo_id, $libro_id) {
        $sql = "UPDATE prestamos SET fecha_devolucion = CURDATE() WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $prestamo_id);
        $ok = $stmt->execute();

        if ($ok) {
            // Cambiar estado del libro a disponible
            $sql2 = "UPDATE libros SET disponible = 1 WHERE id = :id";
            $stmt2 = $this->conn->prepare($sql2);
            $stmt2->bindParam(":id", $libro_id);
            $stmt2->execute();
        }        
        return $ok;
    }

    // Listar prestamos
    public function listar() {
        $sql = "SELECT p.id, u.nombre as usuario, l.titulo as libro, l.id as libro_id,
                       p.fecha_prestamo, p.fecha_devolucion
                FROM prestamos p
                JOIN usuarios u ON p.usuario_id = u.id
                JOIN libros l ON p.libro_id = l.id";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}


