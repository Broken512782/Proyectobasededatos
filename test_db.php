<?php
require_once 'config/config.php';
require_once 'config/database.php';
try {
    $db = Database::getInstance();
    echo "Conexión exitosa a la base de datos!";
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
?>