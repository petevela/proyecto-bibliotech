<<?php
require_once "modelos/Categoria.php";

class CategoriaController {
    private $categoriaModel;

    public function __construct() {        
        $this->categoriaModel = new Autor();
    }

    public function listarAutor() {
        return $this->categoriaModel->listar();
    }
}
