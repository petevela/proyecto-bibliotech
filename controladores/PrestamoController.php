<?php
require_once "modelos/Prestamo.php";
require_once "modelos/Usuario.php";
require_once "modelos/Libro.php";

class PrestamoController {
    private $prestamoModel;
    private $usuarioModel;
    private $libroModel;

    public function __construct() {
        $this->prestamoModel = new Prestamo();
        $this->usuarioModel = new Usuario();
        $this->libroModel = new Libro();
    }

    public function registrarPrestamo($libro_id, $usuario_id) {
        return $this->prestamoModel->registrar($libro_id, $usuario_id);
    }

    public function devolverPrestamo($prestamo_id, $libro_id) {
        return $this->prestamoModel->devolver($prestamo_id, $libro_id);
    }

    public function listarPrestamos() {
        return $this->prestamoModel->listar();
    }

    public function listarUsuarios() {
        return $this->usuarioModel->listar();
    }

    public function listarLibrosDisponibles() {
        $sql = "SELECT * FROM libros WHERE disponible = 1";
        $stmt = (new Conexion())->getConexion()->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}


