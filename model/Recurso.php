<?php
// models/Recurso.php
require_once __DIR__ . '/../config/database.php';

class Recurso {
    private $recurso_id;
    private $nombre;
    private $tipo;
    private $estado;

    public function __construct($nombre, $tipo, $estado, $recurso_id = null) {
        $this->recurso_id = $recurso_id;
        $this->nombre = $nombre;
        $this->tipo = $tipo;
        $this->estado = $estado;
    }

    // Getters y Setters
    public function getRecursoId() { return $this->recurso_id; }
    public function setRecursoId($recurso_id) { $this->recurso_id = $recurso_id; }
    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function getTipo() { return $this->tipo; }
    public function setTipo($tipo) { $this->tipo = $tipo; }
    public function getEstado() { return $this->estado; }
    public function setEstado($estado) { $this->estado = $estado; }

    public function create() {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO recurso (nombre, tipo, estado) VALUES (:nombre, :tipo, :estado)");
        $stmt->execute([
            ':nombre' => $this->nombre,
            ':tipo' => $this->tipo,
            ':estado' => $this->estado
        ]);
        $this->recurso_id = $db->lastInsertId();
        Database::logAccess(0, "Create Recurso");
    }

    public static function read($id) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM recurso WHERE recurso_id = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new self($data['nombre'], $data['tipo'], $data['estado'], $data['recurso_id']);
        }
        return null;
    }

    public function update() {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE recurso SET nombre = :nombre, tipo = :tipo, estado = :estado WHERE recurso_id = :id");
        $stmt->execute([
            ':nombre' => $this->nombre,
            ':tipo' => $this->tipo,
            ':estado' => $this->estado,
            ':id' => $this->recurso_id
        ]);
        Database::logAccess(0, "Update Recurso");
    }

    public function delete() {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM recurso WHERE recurso_id = :id");
        $stmt->execute([':id' => $this->recurso_id]);
        Database::logAccess(0, "Delete Recurso");
    }

    public static function getAll() {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM recurso");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $recursos = [];
        foreach ($data as $item) {
            $recursos[] = new self($item['nombre'], $item['tipo'], $item['estado'], $item['recurso_id']);
        }
        return $recursos;
    }
}
?>