<?php
// models/Rol.php
require_once __DIR__ . '/../config/database.php';

class Rol {
    private $rol_id;
    private $nombre;

    public function __construct($nombre, $rol_id = null) {
        $this->rol_id = $rol_id;
        $this->nombre = $nombre;
    }

    // Getters y Setters
    public function getRolId() { return $this->rol_id; }
    public function setRolId($rol_id) { $this->rol_id = $rol_id; }
    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }

    public function create() {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO rol (nombre) VALUES (:nombre)");
        $stmt->execute([
            ':nombre' => $this->nombre
        ]);
        $this->rol_id = $db->lastInsertId();
        Database::logAccess(0, "Create Rol");
    }

    public static function read($id) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM rol WHERE rol_id = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new self($data['nombre'], $data['rol_id']);
        }
        return null;
    }

    public function update() {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE rol SET nombre = :nombre WHERE rol_id = :id");
        $stmt->execute([
            ':nombre' => $this->nombre,
            ':id' => $this->rol_id
        ]);
        Database::logAccess(0, "Update Rol");
    }

    public function delete() {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM rol WHERE rol_id = :id");
        $stmt->execute([':id' => $this->rol_id]);
        Database::logAccess(0, "Delete Rol");
    }

    public static function getAll() {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM rol");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $roles = [];
        foreach ($data as $item) {
            $roles[] = new self($item['nombre'], $item['rol_id']);
        }
        return $roles;
    }
}
?>