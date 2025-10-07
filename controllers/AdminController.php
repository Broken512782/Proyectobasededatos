<?php
// controllers/AdminController.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Administrador.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Recurso.php';

class AdminController {
    public function dashboard() {
        if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
            header('Location: /?controller=auth&action=login');
            exit;
        }
        Database::logAccess($_SESSION['usuario_id'], "Access Dashboard");
        $usuarios = Usuario::getAll();
        $recursos = Recurso::getAll();
        require_once VIEW_PATH . 'admin/dashboard.php';
    }

    public function manageUsers() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $correo = filter_var($_POST['correo'] ?? '', FILTER_SANITIZE_EMAIL);
            $contrasena = password_hash($_POST['contrasena'] ?? '', PASSWORD_DEFAULT);
            $rol_id = filter_var($_POST['rol_id'] ?? '', FILTER_SANITIZE_NUMBER_INT);

            if (empty($correo) || empty($contrasena) || empty($rol_id)) {
                $_SESSION['error'] = 'Campos obligatorios vacíos';
                header('Location: /?controller=admin&action=manage-users');
                exit;
            }

            $usuario = new Usuario($correo, $contrasena, $rol_id);
            $usuario->create();
            header('Location: /?controller=admin&action=manage-users');
            exit;
        }
        $usuarios = Usuario::getAll();
        require_once VIEW_PATH . 'admin/manage-users.php';
    }

    public function manageResources() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = filter_var($_POST['nombre'] ?? '', FILTER_SANITIZE_STRING);
            $tipo = filter_var($_POST['tipo'] ?? '', FILTER_SANITIZE_STRING);
            $estado = filter_var($_POST['estado'] ?? '', FILTER_SANITIZE_STRING);

            if (empty($nombre) || empty($tipo) || empty($estado)) {
                $_SESSION['error'] = 'Campos obligatorios vacíos';
                header('Location: /?controller=admin&action=manage-resources');
                exit;
            }

            $recurso = new Recurso($nombre, $tipo, $estado);
            $recurso->create();
            header('Location: /?controller=admin&action=manage-resources');
            exit;
        }
        $recursos = Recurso::getAll();
        require_once VIEW_PATH . 'admin/manage-resources.php';
    }
}
?>