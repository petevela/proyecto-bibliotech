<?php
require_once "modelos/Libro.php";
require_once "modelos/Autor.php";
require_once 'modelos/Categoria.php';

class LibroController {
    private $libroModel;
    private $autorModel;
    private $categoriaModel;

    public function __construct() {
        $this->libroModel = new Libro();
        $this->autorModel = new Autor();
        $this->categoriaModel = new Categoria();
    }

    public function registrarLibro($titulo, $autor, $categoria) {
        return $this->libroModel->agregar($titulo, $autor, $categoria);
    }

    public function listarLibros() {
        return $this->libroModel->listar();
    }

    public function eliminarLibro($id) {
        return $this->libroModel->eliminar($id);
    }

    public function actualizarLibro($libro_id, $titulo, $autor, $categoria) {
        return $this->libroModel->actualizar($libro_id, $titulo, $autor, $categoria);
    }

    public function obtenerLibro($id) {
        return $this->libroModel->obtenerLibro($id);
    }
    
    public function autor($param) {
        return $this->autorModel->listar();        
    }
    
    public function categoria($param) {
        return $this->categoriaModel->listar();
    }
}



