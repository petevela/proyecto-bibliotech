<?php
if(isset($_GET['req'])){
    switch ($_GET['req']){
        case 1:
            $autor = "";
            $categoria = "";
            require_once "controladores/LibroController.php";          
            $libroController = new LibroController();
            // Registrar libro
            if (isset($_POST['registrarLibro'])) {
                $titulo = $_POST['titulo'];
                $autor = $_POST['autor'];
                $categoria = $_POST['categoria'];
                $libroController->registrarLibro($titulo, $autor, $categoria);
            }
            // Eliminar libro
            if (isset($_GET['eliminar'])) {
                $id = $_GET['eliminar'];
                $libroController->eliminarLibro($id);
            }
            //actualizar
            if(isset($_GET['actualizar'])){
                $id = $_GET['actualizar'];
                $objLibro = $libroController->obtenerLibro($id);
            }
            // Registrar libro
            if (isset($_POST['actualizarLibro'])) {
                $libro_id = $_POST["libro_id"];
                $titulo = $_POST['titulo'];
                $autor = $_POST['autor'];
                $categoria = $_POST['categoria'];
                $libroController->actualizarLibro($libro_id, $titulo, $autor, $categoria);
                header('Location: '.'/index.php?req=1');
            }
            // Listar datos
            $autor = $libroController->autor($autor);
            $categoria = $libroController->categoria($categoria);
            $libros = $libroController->listarLibros();
            include "vistas/lista_libros.php";   
        break;
        case 2:
            require_once "controladores/UsuarioController.php";
            $usuarioController = new UsuarioController();
            // Registrar usuario si se envía el formulario
            if (isset($_POST['registrar'])) {
                $nombre = $_POST['nombre'];
                $email = $_POST['email'];
                $usuarioController->registrarUsuario($nombre, $email);
            }
            // Listar usuarios
            $usuarios = $usuarioController->listarUsuarios();
            include "vistas/usuarios.php";
        break;
        case 3:
            require_once "controladores/PrestamoController.php";
            $prestamoController = new PrestamoController();
            // Registrar préstamo
            if (isset($_POST['prestar'])) {
                $usuario_id = $_POST['usuario_id'];
                $libro_id = $_POST['libro_id'];
                $prestamoController->registrarPrestamo($libro_id, $usuario_id);
            }
            // Devolver libro
            if (isset($_POST['devolver'])) {
                $prestamo_id = $_POST['prestamo_id'];
                $libro_id = $_POST['libro_id'];
                $prestamoController->devolverPrestamo($prestamo_id, $libro_id);
            }
            // Listar datos
            $usuarios = $prestamoController->listarUsuarios();
            $libros   = $prestamoController->listarLibrosDisponibles();
            $prestamos = $prestamoController->listarPrestamos();
            include "vistas/prestamos.php";
        break;
        default:
        break;        
    }      
    exit;
}





?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca - PHP</title>
</head>
<body>
    <h1>Gestión de Biblioteca</h1>
    <nav>
        <ul>
            <a href="index.php?req=1">Listar libro</a>
        </ul>
        <ul>
            <a href="index.php?req=2">Crear usuario</a>
        </ul>
        <ul>
            <a href="index.php?req=3">Prestamo</a>
        </ul>
    </nav>
    
</body>
</html>


