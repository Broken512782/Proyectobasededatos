<?php
// models/Modulo.php
require_once __DIR__ . '/../config/database.php';

class Modulo {
    private $modulo_id;
    private $nombre;
    private $descripcion;

    public function __construct($nombre, $descripcion, $modulo_id = null) {
        $this->modulo_id = $modulo_id;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
    }

    // Getters y Setters
    public function getModuloId() { return $this->modulo_id; }
    public function setModuloId($modulo_id) { $this->modulo_id = $modulo_id; }
    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function getDescripcion() { return $this->descripcion; }
    public function setDescripcion($descripcion) { $this->descripcion = $descripcion; }

    public function create() {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO modulo (nombre, descripcion) VALUES (:nombre, :descripcion)");
        $stmt->execute([
            ':nombre' => $this->nombre,
            ':descripcion' => $this->descripcion
        ]);
        $this->modulo_id = $db->lastInsertId();
        Database::logAccess(0, "Create Modulo");
    }

    public static function read($id) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM modulo WHERE modulo_id = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new self($data['nombre'], $data['descripcion'], $data['modulo_id']);
        }
        return null;
    }

    public function update() {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE modulo SET nombre = :nombre, descripcion = :descripcion WHERE modulo_id = :id");
        $stmt->execute([
            ':nombre' => $this->nombre,
            ':descripcion' => $this->descripcion,
            ':id' => $this->modulo_id
        ]);
        Database::logAccess(0, "Update Modulo");
    }

    public function delete() {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM modulo WHERE modulo_id = :id");
        $stmt->execute([':id' => $this->modulo_id]);
        Database::logAccess(0, "Delete Modulo");
    }

    public static function getAll() {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM modulo");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $modulos = [];
        foreach ($data as $item) {
            $modulos[] = new self($item['nombre'], $item['descripcion'], $item['modulo_id']);
        }
        return $modulos;
    }
}
?>