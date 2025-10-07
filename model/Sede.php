<?php
// models/Sede.php
require_once __DIR__ . '/../config/database.php';

class Sede {
    private $sede_id;
    private $nombre;
    private $direccion;
    private $telefono;

    public function __construct($nombre, $direccion, $telefono, $sede_id = null) {
        $this->sede_id = $sede_id;
        $this->nombre = $nombre;
        $this->direccion = $direccion;
        $this->telefono = $telefono;
    }

    // Getters y Setters
    public function getSedeId() { return $this->sede_id; }
    public function setSedeId($sede_id) { $this->sede_id = $sede_id; }
    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function getDireccion() { return $this->direccion; }
    public function setDireccion($direccion) { $this->direccion = $direccion; }
    public function getTelefono() { return $this->telefono; }
    public function setTelefono($telefono) { $this->telefono = $telefono; }

    public function create() {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO sede (nombre, direccion, telefono) VALUES (:nombre, :direccion, :telefono)");
        $stmt->execute([
            ':nombre' => $this->nombre,
            ':direccion' => $this->direccion,
            ':telefono' => $this->telefono
        ]);
        $this->sede_id = $db->lastInsertId();
        Database::logAccess(0, "Create Sede");
    }

    public static function read($id) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM sede WHERE sede_id = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new self($data['nombre'], $data['direccion'], $data['telefono'], $data['sede_id']);
        }
        return null;
    }

    public function update() {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE sede SET nombre = :nombre, direccion = :direccion, telefono = :telefono WHERE sede_id = :id");
        $stmt->execute([
            ':nombre' => $this->nombre,
            ':direccion' => $this->direccion,
            ':telefono' => $this->telefono,
            ':id' => $this->sede_id
        ]);
        Database::logAccess(0, "Update Sede");
    }

    public function delete() {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM sede WHERE sede_id = :id");
        $stmt->execute([':id' => $this->sede_id]);
        Database::logAccess(0, "Delete Sede");
    }

    public static function getAll() {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM sede");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $sedes = [];
        foreach ($data as $item) {
            $sedes[] = new self($item['nombre'], $item['direccion'], $item['telefono'], $item['sede_id']);
        }
        return $sedes;
    }
}
?>