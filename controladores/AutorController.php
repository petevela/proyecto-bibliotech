<?php
require_once "modelos/Autor.php";

class AutorController {
    private $autorModel;

    public function __construct() {        
        $this->autorModel = new Autor();
    }

    public function listarAutor() {
        return $this->autorModel->listar();
    }
}

