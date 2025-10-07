<?php
// index.php (router principal)
require_once __DIR__ . '/config/config.php';

session_start();

// Chequeo de expiración de sesión (30 min = 1800 seg)
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
    session_unset();
    session_destroy();
    header('Location: /?controller=auth&action=login');
    exit;
}
$_SESSION['last_activity'] = time();

$controller = $_GET['controller'] ?? 'auth';
$action = $_GET['action'] ?? 'login';
$rut = $_GET['rut'] ?? null;

$controllerFile = CONTROLLER_PATH . ucfirst($controller) . 'Controller.php';
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controllerClass = ucfirst($controller) . 'Controller';
    if (class_exists($controllerClass)) {
        $controllerInstance = new $controllerClass();
        if (method_exists($controllerInstance, $action)) {
            $controllerInstance->$action($rut);
        } else {
            $_SESSION['error'] = 'Acción no encontrada';
            header('Location: /?controller=auth&action=login');
            exit;
        }
    } else {
        $_SESSION['error'] = 'Clase de controlador no encontrada';
        header('Location: /?controller=auth&action=login');
        exit;
    }
} else {
    $_SESSION['error'] = 'Controlador no encontrado';
    header('Location: /?controller=auth&action=login');
    exit;
}
?>