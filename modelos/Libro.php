<?php
require_once "Conexion.php";

class Libro {
    private $conn;

    public function __construct() {
        //conexion a la bd
        $conexion = new Conexion();
        $this->conn = $conexion->getConexion();
    }

    //insertar libro
    public function agregar($titulo, $autor, $categoria) {
        $sql = "INSERT INTO libros (titulo, autor_id, categoria_id, disponible) 
                VALUES (:titulo, :autor, :categoria, 1)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":titulo", $titulo);
        $stmt->bindParam(":autor", $autor);
        $stmt->bindParam(":categoria", $categoria);
        return $stmt->execute();
    }

    //listar libros
    public function listar() {
        $sql = "SELECT 
                l.*,
                a.nombre as nombre_autor,
                c.nombre as nombre_categoria                
                FROM 
                libros as l 
                inner join autores as a on l.autor_id=a.id
                inner join categorias as c on l.categoria_id=c.id
                ";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //lista libros disponibles
    public function listarDisponibles() {
        $sql = "SELECT * FROM libros WHERE disponible = 1";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //eliminar libro
    public function eliminar($id) {
        $sql = "DELETE FROM libros WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    //lista libros disponibles
    public function obtenerLibro($libro_id)
    {
        $sql = "SELECT * FROM libros WHERE id = :id";
        $stmt = $this->conn->prepare($sql); // usar prepare en vez de query
        $stmt->bindParam(":id", $libro_id, PDO::PARAM_INT);
        $stmt->execute(); // ejecutar la consulta
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //actualziar libro
    public function actualizar($libro_id, $titulo, $autor, $categoria)
    {
        // Cambiar estado del libro a disponible
        $sql = "UPDATE libros 
            SET titulo = :titulo, autor_id = :autor, categoria_id = :categoria 
            WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(":titulo", $titulo);
        $stmt->bindParam(":autor", $autor);
        $stmt->bindParam(":categoria", $categoria);
        $stmt->bindParam(":id", $libro_id);

        return $stmt->execute();
    }
}


