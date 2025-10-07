<?php
// models/Actividad.php
require_once __DIR__ . '/../config/database.php';

class Actividad {
    private $actividad_id;
    private $nombre;
    private $descripcion;
    private $fecha;

    public function __construct($nombre, $descripcion, $fecha, $actividad_id = null) {
        $this->actividad_id = $actividad_id;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->fecha = $fecha;
    }

    // Getters y Setters
    public function getActividadId() { return $this->actividad_id; }
    public function setActividadId($actividad_id) { $this->actividad_id = $actividad_id; }
    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function getDescripcion() { return $this->descripcion; }
    public function setDescripcion($descripcion) { $this->descripcion = $descripcion; }
    public function getFecha() { return $this->fecha; }
    public function setFecha($fecha) { $this->fecha = $fecha; }

    public function create() {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO actividad (nombre, descripcion, fecha) VALUES (:nombre, :descripcion, :fecha)");
        $stmt->execute([
            ':nombre' => $this->nombre,
            ':descripcion' => $this->descripcion,
            ':fecha' => $this->fecha
        ]);
        $this->actividad_id = $db->lastInsertId();
        Database::logAccess(0, "Create Actividad"); // 0 si no hay usuario asociado
    }

    public static function read($id) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM actividad WHERE actividad_id = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new self($data['nombre'], $data['descripcion'], $data['fecha'], $data['actividad_id']);
        }
        return null;
    }

    public function update() {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE actividad SET nombre = :nombre, descripcion = :descripcion, fecha = :fecha WHERE actividad_id = :id");
        $stmt->execute([
            ':nombre' => $this->nombre,
            ':descripcion' => $this->descripcion,
            ':fecha' => $this->fecha,
            ':id' => $this->actividad_id
        ]);
        Database::logAccess(0, "Update Actividad");
    }

    public function delete() {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM actividad WHERE actividad_id = :id");
        $stmt->execute([':id' => $this->actividad_id]);
        Database::logAccess(0, "Delete Actividad");
    }

    public static function getAll() {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM actividad");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $actividades = [];
        foreach ($data as $item) {
            $actividades[] = new self($item['nombre'], $item['descripcion'], $item['fecha'], $item['actividad_id']);
        }
        return $actividades;
    }
}
?>