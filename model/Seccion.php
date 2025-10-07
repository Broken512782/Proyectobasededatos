<?php
// models/Seccion.php
require_once __DIR__ . '/../config/database.php';

class Seccion {
    private $seccion_id;
    private $nombre;
    private $curso_id;
    private $sede_id;

    public function __construct($nombre, $curso_id, $sede_id, $seccion_id = null) {
        $this->seccion_id = $seccion_id;
        $this->nombre = $nombre;
        $this->curso_id = $curso_id;
        $this->sede_id = $sede_id;
    }

    // Getters y Setters
    public function getSeccionId() { return $this->seccion_id; }
    public function setSeccionId($seccion_id) { $this->seccion_id = $seccion_id; }
    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function getCursoId() { return $this->curso_id; }
    public function setCursoId($curso_id) { $this->curso_id = $curso_id; }
    public function getSedeId() { return $this->sede_id; }
    public function setSedeId($sede_id) { $this->sede_id = $sede_id; }

    public function create() {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO seccion (nombre, curso_id, sede_id) VALUES (:nombre, :curso_id, :sede_id)");
        $stmt->execute([
            ':nombre' => $this->nombre,
            ':curso_id' => $this->curso_id,
            ':sede_id' => $this->sede_id
        ]);
        $this->seccion_id = $db->lastInsertId();
        Database::logAccess(0, "Create Seccion");
    }

    public static function read($id) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM seccion WHERE seccion_id = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new self($data['nombre'], $data['curso_id'], $data['sede_id'], $data['seccion_id']);
        }
        return null;
    }

    public function update() {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE seccion SET nombre = :nombre, curso_id = :curso_id, sede_id = :sede_id WHERE seccion_id = :id");
        $stmt->execute([
            ':nombre' => $this->nombre,
            ':curso_id' => $this->curso_id,
            ':sede_id' => $this->sede_id,
            ':id' => $this->seccion_id
        ]);
        Database::logAccess(0, "Update Seccion");
    }

    public function delete() {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM seccion WHERE seccion_id = :id");
        $stmt->execute([':id' => $this->seccion_id]);
        Database::logAccess(0, "Delete Seccion");
    }

    public static function getAll() {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM seccion");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $secciones = [];
        foreach ($data as $item) {
            $secciones[] = new self($item['nombre'], $item['curso_id'], $item['sede_id'], $item['seccion_id']);
        }
        return $secciones;
    }
}
?>