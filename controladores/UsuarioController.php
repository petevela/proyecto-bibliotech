<?php
require_once "modelos/Usuario.php";

class UsuarioController {
    private $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
    }

    public function registrarUsuario($nombre, $email) {
        return $this->usuarioModel->agregar($nombre, $email);
    }

    public function listarUsuarios() {
        return $this->usuarioModel->listar();
    }
}


