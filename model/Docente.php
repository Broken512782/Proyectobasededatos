<?php
// models/Docente.php
require_once __DIR__ . '/Persona.php';

class Docente extends Persona {
    private $especialidad;
    private $usuario_id;

    public function __construct($rut, $nombre, $apellido, $especialidad, $usuario_id, $email = null, $telefono = null) {
        parent::__construct($rut, $nombre, $apellido, $email, $telefono);
        $this->especialidad = $especialidad;
        $this->usuario_id = $usuario_id;
    }

    // Getters y Setters adicionales
    public function getEspecialidad() { return $this->especialidad; }
    public function setEspecialidad($especialidad) { $this->especialidad = $especialidad; }
    public function getUsuarioId() { return $this->usuario_id; }
    public function setUsuarioId($usuario_id) { $this->usuario_id = $usuario_id; }

    public function create() {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO docente (rut, nombre, apellido, email, telefono, especialidad, usuario_id) VALUES (:rut, :nombre, :apellido, :email, :telefono, :especialidad, :usuario_id)");
        $stmt->execute([
            ':rut' => $this->rut,
            ':nombre' => $this->nombre,
            ':apellido' => $this->apellido,
            ':email' => $this->email,
            ':telefono' => $this->telefono,
            ':especialidad' => $this->especialidad,
            ':usuario_id' => $this->usuario_id
        ]);
        Database::logAccess($this->usuario_id, "Create Docente");
    }

    public static function read($rut) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM docente WHERE rut = :rut");
        $stmt->execute([':rut' => $rut]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new self($data['rut'], $data['nombre'], $data['apellido'], $data['especialidad'], $data['usuario_id'], $data['email'], $data['telefono']);
        }
        return null;
    }

    public function update() {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE docente SET nombre = :nombre, apellido = :apellido, email = :email, telefono = :telefono, especialidad = :especialidad, usuario_id = :usuario_id WHERE rut = :rut");
        $stmt->execute([
            ':nombre' => $this->nombre,
            ':apellido' => $this->apellido,
            ':email' => $this->email,
            ':telefono' => $this->telefono,
            ':especialidad' => $this->especialidad,
            ':usuario_id' => $this->usuario_id,
            ':rut' => $this->rut
        ]);
        Database::logAccess($this->usuario_id, "Update Docente");
    }

    public function delete() {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM docente WHERE rut = :rut");
        $stmt->execute([':rut' => $this->rut]);
        Database::logAccess($this->usuario_id, "Delete Docente");
    }

    public static function getAll() {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM docente");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $docentes = [];
        foreach ($data as $item) {
            $docentes[] = new self($item['rut'], $item['nombre'], $item['apellido'], $item['especialidad'], $item['usuario_id'], $item['email'] ?? null, $item['telefono'] ?? null);
        }
        return $docentes;
    }
}
?>