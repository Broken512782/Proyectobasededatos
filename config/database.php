<?php
// config/database.php

require_once __DIR__ . '/config.php';

class Database {
    private static $instance = null;
    private $conn;

    private function __construct() {
        try {
            $this->conn = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $e) {
            $log = fopen(__DIR__ . '/../../logs/db_errors.log', 'a');
            fwrite($log, date('Y-m-d H:i:s') . " - Error: " . $e->getMessage() . PHP_EOL);
            fclose($log);
            if (DEBUG) {
                die("Error de conexión: " . $e->getMessage());
            } else {
                die("Error de conexión. Contacte al administrador.");
            }
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance->conn;
    }

    public function closeConnection() {
        self::$instance = null;
    }

    public static function logAccess($user_id, $action) {
        $db = self::getInstance();
        $stmt = $db->prepare("INSERT INTO logs (user_id, action) VALUES (:user_id, :action)");
        $stmt->execute([
            ':user_id' => $user_id,
            ':action' => $action
        ]);
    }
}
?>