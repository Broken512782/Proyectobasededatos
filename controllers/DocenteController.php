<?php
// controllers/DocenteController.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Docente.php';

class DocenteController {
    public function index() {
        $docentes = Docente::getAll();
        require_once VIEW_PATH . 'docentes/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $rut = filter_var($_POST['rut'] ?? '', FILTER_SANITIZE_STRING);
            $nombre = filter_var($_POST['nombre'] ?? '', FILTER_SANITIZE_STRING);
            $apellido = filter_var($_POST['apellido'] ?? '', FILTER_SANITIZE_STRING);
            $especialidad = filter_var($_POST['especialidad'] ?? '', FILTER_SANITIZE_STRING);
            $usuario_id = filter_var($_POST['usuario_id'] ?? '', FILTER_SANITIZE_NUMBER_INT);

            if (empty($rut) || empty($nombre) || empty($apellido)) {
                $_SESSION['error'] = 'Campos obligatorios vacíos';
                header('Location: /?controller=docente&action=create');
                exit;
            }

            $docente = new Docente($rut, $nombre, $apellido, $especialidad, $usuario_id);
            $docente->create();
            header('Location: /?controller=docente&action=index');
            exit;
        }
        require_once VIEW_PATH . 'docentes/create.php';
    }

    public function edit($rut) {
        $docente = Docente::read($rut);
        if (!$docente) {
            header('Location: /?controller=docente&action=index');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $docente->setNombre(filter_var($_POST['nombre'] ?? '', FILTER_SANITIZE_STRING));
            $docente->setApellido(filter_var($_POST['apellido'] ?? '', FILTER_SANITIZE_STRING));
            $docente->setEspecialidad(filter_var($_POST['especialidad'] ?? '', FILTER_SANITIZE_STRING));
            $docente->setUsuarioId(filter_var($_POST['usuario_id'] ?? '', FILTER_SANITIZE_NUMBER_INT));
            $docente->update();
            header('Location: /?controller=docente&action=index');
            exit;
        }
        require_once VIEW_PATH . 'docentes/edit.php';
    }

    public function delete($rut) {
        $docente = Docente::read($rut);
        if ($docente) {
            $docente->delete();
        }
        header('Location: /?controller=docente&action=index');
        exit;
    }
}
?>