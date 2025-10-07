<?php
// models/Calificacion.php
require_once __DIR__ . '/../config/database.php';

class Calificacion {
    private $calificacion_id;
    private $estudiante_rut;
    private $modulo_id;
    private $docente_rut;
    private $nota;
    private $fecha;

    public function __construct($estudiante_rut, $modulo_id, $docente_rut, $nota, $fecha, $calificacion_id = null) {
        $this->calificacion_id = $calificacion_id;
        $this->estudiante_rut = $estudiante_rut;
        $this->modulo_id = $modulo_id;
        $this->docente_rut = $docente_rut;
        $this->nota = $nota;
        $this->fecha = $fecha;
    }

    // Getters y Setters
    public function getCalificacionId() { return $this->calificacion_id; }
    public function setCalificacionId($calificacion_id) { $this->calificacion_id = $calificacion_id; }
    public function getEstudianteRut() { return $this->estudiante_rut; }
    public function setEstudianteRut($estudiante_rut) { $this->estudiante_rut = $estudiante_rut; }
    public function getModuloId() { return $this->modulo_id; }
    public function setModuloId($modulo_id) { $this->modulo_id = $modulo_id; }
    public function getDocenteRut() { return $this->docente_rut; }
    public function setDocenteRut($docente_rut) { $this->docente_rut = $docente_rut; }
    public function getNota() { return $this->nota; }
    public function setNota($nota) { $this->nota = $nota; }
    public function getFecha() { return $this->fecha; }
    public function setFecha($fecha) { $this->fecha = $fecha; }

    public function create() {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO calificacion (estudiante_rut, modulo_id, docente_rut, nota, fecha) VALUES (:estudiante_rut, :modulo_id, :docente_rut, :nota, :fecha)");
        $stmt->execute([
            ':estudiante_rut' => $this->estudiante_rut,
            ':modulo_id' => $this->modulo_id,
            ':docente_rut' => $this->docente_rut,
            ':nota' => $this->nota,
            ':fecha' => $this->fecha
        ]);
        $this->calificacion_id = $db->lastInsertId();
        Database::logAccess(0, "Create Calificacion");
    }

    public static function read($id) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM calificacion WHERE calificacion_id = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new self($data['estudiante_rut'], $data['modulo_id'], $data['docente_rut'], $data['nota'], $data['fecha'], $data['calificacion_id']);
        }
        return null;
    }

    public function update() {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE calificacion SET estudiante_rut = :estudiante_rut, modulo_id = :modulo_id, docente_rut = :docente_rut, nota = :nota, fecha = :fecha WHERE calificacion_id = :id");
        $stmt->execute([
            ':estudiante_rut' => $this->estudiante_rut,
            ':modulo_id' => $this->modulo_id,
            ':docente_rut' => $this->docente_rut,
            ':nota' => $this->nota,
            ':fecha' => $this->fecha,
            ':id' => $this->calificacion_id
        ]);
        Database::logAccess(0, "Update Calificacion");
    }

    public function delete() {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM calificacion WHERE calificacion_id = :id");
        $stmt->execute([':id' => $this->calificacion_id]);
        Database::logAccess(0, "Delete Calificacion");
    }

    public static function getAll() {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM calificacion");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $calificaciones = [];
        foreach ($data as $item) {
            $calificaciones[] = new self($item['estudiante_rut'], $item['modulo_id'], $item['docente_rut'], $item['nota'], $item['fecha'], $item['calificacion_id']);
        }
        return $calificaciones;
    }
}
?>