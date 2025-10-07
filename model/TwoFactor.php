<?php
// models/TwoFactor.php
require_once __DIR__ . '/../config/database.php';

class TwoFactor {
    private $usuario_id;
    private $secret_key;
    private $activado;
    private $fecha_activacion;

    public function __construct($usuario_id, $secret_key, $activado, $fecha_activacion = null) {
        $this->usuario_id = $usuario_id;
        $this->secret_key = $secret_key;
        $this->activado = $activado;
        $this->fecha_activacion = $fecha_activacion;
    }

    // Getters y Setters
    public function getUsuarioId() { return $this->usuario_id; }
    public function setUsuarioId($usuario_id) { $this->usuario_id = $usuario_id; }
    public function getSecretKey() { return $this->secret_key; }
    public function setSecretKey($secret_key) { $this->secret_key = $secret_key; }
    public function getActivado() { return $this->activado; }
    public function setActivado($activado) { $this->activado = $activado; }
    public function getFechaActivacion() { return $this->fecha_activacion; }
    public function setFechaActivacion($fecha_activacion) { $this->fecha_activacion = $fecha_activacion; }

    public function create() {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO twofactor (usuario_id, secret_key, activado, fecha_activacion) VALUES (:usuario_id, :secret_key, :activado, :fecha_activacion)");
        $stmt->execute([
            ':usuario_id' => $this->usuario_id,
            ':secret_key' => $this->secret_key,
            ':activado' => $this->activado,
            ':fecha_activacion' => $this->fecha_activacion
        ]);
        Database::logAccess($this->usuario_id, "Create TwoFactor");
    }

    public static function read($usuario_id) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM twofactor WHERE usuario_id = :usuario_id");
        $stmt->execute([':usuario_id' => $usuario_id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new self($data['usuario_id'], $data['secret_key'], $data['activado'], $data['fecha_activacion']);
        }
        return null;
    }

    public function update() {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE twofactor SET secret_key = :secret_key, activado = :activado, fecha_activacion = :fecha_activacion WHERE usuario_id = :usuario_id");
        $stmt->execute([
            ':secret_key' => $this->secret_key,
            ':activado' => $this->activado,
            ':fecha_activacion' => $this->fecha_activacion,
            ':usuario_id' => $this->usuario_id
        ]);
        Database::logAccess($this->usuario_id, "Update TwoFactor");
    }

    public function delete() {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM twofactor WHERE usuario_id = :usuario_id");
        $stmt->execute([':usuario_id' => $this->usuario_id]);
        Database::logAccess($this->usuario_id, "Delete TwoFactor");
    }

    public static function getAll() {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM twofactor");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $twoFactors = [];
        foreach ($data as $item) {
            $twoFactors[] = new self($item['usuario_id'], $item['secret_key'], $item['activado'], $item['fecha_activacion']);
        }
        return $twoFactors;
    }
}
?>