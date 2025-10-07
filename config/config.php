<?php
// config/config.php

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'app_user');
define('DB_PASS', 'secure_pass123');
define('DB_NAME', 'cecadeg1_grupo5');
define('DB_CHARSET', 'utf8mb4');

// Rutas base del proyecto
define('BASE_PATH', __DIR__ . '/../');
define('PUBLIC_PATH', BASE_PATH . 'public/');
define('VIEW_PATH', BASE_PATH . 'views/');
define('MODEL_PATH', BASE_PATH . 'models/');
define('CONTROLLER_PATH', BASE_PATH . 'controllers/');
define('ASSETS_PATH', BASE_PATH . 'assets/');

// Configuración de la aplicación
define('APP_NAME', 'Colegio Alemán Intranet');
define('DEBUG', true); // Habilitar/deshabilitar modo debug

// Zona horaria
date_default_timezone_set('America/Santiago');

// Iniciar sesión si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>