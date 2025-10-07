<?php
// controllers/AuthController.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/TwoFactor.php';

class AuthController {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $correo = filter_var($_POST['correo'] ?? '', FILTER_SANITIZE_EMAIL);
            $contrasena = $_POST['contrasena'] ?? '';

            if (empty($correo) || empty($contrasena)) {
                $_SESSION['error'] = 'Todos los campos son obligatorios';
                header('Location: /?controller=auth&action=login');
                exit;
            }

            $usuario = Usuario::readByCorreo($correo);
            if ($usuario && password_verify($contrasena, $usuario->getContrasena())) {
                $_SESSION['usuario_id'] = $usuario->getUsuarioId();
                $_SESSION['rol_id'] = $usuario->getRolId();

                $usuario->setUltimaConexion(date('Y-m-d H:i:s'));
                $usuario->setIntentosFallidos(0);
                $usuario->update();

                $twoFactor = TwoFactor::read($usuario->getUsuarioId());
                if ($twoFactor && $twoFactor->getActivado()) {
                    header('Location: /?controller=auth&action=verifyTwoFactor');
                    exit;
                }
                header('Location: /?controller=admin&action=dashboard');
                exit;
            } else {
                if ($usuario) {
                    $usuario->setIntentosFallidos($usuario->getIntentosFallidos() + 1);
                    $usuario->update();
                }
                $_SESSION['error'] = 'Credenciales inválidas';
                header('Location: /?controller=auth&action=login');
                exit;
            }
        }
        require_once VIEW_PATH . 'auth/login.php';
    }

    public function logout() {
        session_destroy();
        header('Location: /?controller=auth&action=login');
        exit;
    }

    public function verifyTwoFactor() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $code = $_POST['code'] ?? '';
            $usuario_id = $_SESSION['usuario_id'] ?? null;
            if ($usuario_id && !empty($code)) {
                $twoFactor = TwoFactor::read($usuario_id);
                // Placeholder para verificación de 2FA
                if ($code === '123456') {
                    header('Location: /?controller=admin&action=dashboard');
                    exit;
                } else {
                    $_SESSION['error'] = 'Código 2FA inválido';
                    header('Location: /?controller=auth&action=verifyTwoFactor');
                    exit;
                }
            }
        }
        require_once VIEW_PATH . 'auth/verify-2fa.php';
    }
}
?>