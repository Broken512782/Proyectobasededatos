<?php
// controllers/EstudianteController.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Estudiante.php';

class EstudianteController {
    public function index() {
        $estudiantes = Estudiante::getAll();
        require_once VIEW_PATH . 'estudiantes/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $rut = filter_var($_POST['rut'] ?? '', FILTER_SANITIZE_STRING);
            $nombre = filter_var($_POST['nombre'] ?? '', FILTER_SANITIZE_STRING);
            $apellido = filter_var($_POST['apellido'] ?? '', FILTER_SANITIZE_STRING);
            $fecha_nacimiento = filter_var($_POST['fecha_nacimiento'] ?? '', FILTER_SANITIZE_STRING);
            $genero = filter_var($_POST['genero'] ?? '', FILTER_SANITIZE_STRING);
            $direccion = filter_var($_POST['direccion'] ?? '', FILTER_SANITIZE_STRING);
            $usuario_id = filter_var($_POST['usuario_id'] ?? '', FILTER_SANITIZE_NUMBER_INT);

            if (empty($rut) || empty($nombre) || empty($apellido)) {
                $_SESSION['error'] = 'Campos obligatorios vacíos';
                header('Location: /?controller=estudiante&action=create');
                exit;
            }

            $estudiante = new Estudiante($rut, $nombre, $apellido, $fecha_nacimiento, $genero, $direccion, $usuario_id);
            $estudiante->create();
            header('Location: /?controller=estudiante&action=index');
            exit;
        }
        require_once VIEW_PATH . 'estudiantes/create.php';
    }

    public function edit($rut) {
        $estudiante = Estudiante::read($rut);
        if (!$estudiante) {
            header('Location: /?controller=estudiante&action=index');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $estudiante->setNombre(filter_var($_POST['nombre'] ?? '', FILTER_SANITIZE_STRING));
            $estudiante->setApellido(filter_var($_POST['apellido'] ?? '', FILTER_SANITIZE_STRING));
            $estudiante->setFechaNacimiento(filter_var($_POST['fecha_nacimiento'] ?? '', FILTER_SANITIZE_STRING));
            $estudiante->setGenero(filter_var($_POST['genero'] ?? '', FILTER_SANITIZE_STRING));
            $estudiante->setDireccion(filter_var($_POST['direccion'] ?? '', FILTER_SANITIZE_STRING));
            $estudiante->setUsuarioId(filter_var($_POST['usuario_id'] ?? '', FILTER_SANITIZE_NUMBER_INT));
            $estudiante->update();
            header('Location: /?controller=estudiante&action=index');
            exit;
        }
        require_once VIEW_PATH . 'estudiantes/edit.php';
    }

    public function delete($rut) {
        $estudiante = Estudiante::read($rut);
        if ($estudiante) {
            $estudiante->delete();
        }
        header('Location: /?controller=estudiante&action=index');
        exit;
    }
}
?>