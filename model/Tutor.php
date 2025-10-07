<?php
// models/Tutor.php
require_once __DIR__ . '/Persona.php';

class Tutor extends Persona {
    private $estudiante_rut;
    private $usuario_id;

    public function __construct($rut, $nombre, $apellido, $estudiante_rut, $usuario_id, $email = null, $telefono = null) {
        parent::__construct($rut, $nombre, $apellido, $email, $telefono);
        $this->estudiante_rut = $estudiante_rut;
        $this->usuario_id = $usuario_id;
    }

    // Getters y Setters adicionales
    public function getEstudianteRut() { return $this->estudiante_rut; }
    public function setEstudianteRut($estudiante_rut) { $this->estudiante_rut = $estudiante_rut; }
    public function getUsuarioId() { return $this->usuario_id; }
    public function setUsuarioId($usuario_id) { $this->usuario_id = $usuario_id; }

    public function create() {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO padretutor (rut, nombre, apellido, email, telefono, estudiante_rut, usuario_id) VALUES (:rut, :nombre, :apellido, :email, :telefono, :estudiante_rut, :usuario_id)");
        $stmt->execute([
            ':rut' => $this->rut,
            ':nombre' => $this->nombre,
            ':apellido' => $this->apellido,
            ':email' => $this->email,
            ':telefono' => $this->telefono,
            ':estudiante_rut' => $this->estudiante_rut,
            ':usuario_id' => $this->usuario_id
        ]);
        Database::logAccess($this->usuario_id, "Create Tutor");
    }

    public static function read($rut) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM padretutor WHERE rut = :rut");
        $stmt->execute([':rut' => $rut]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new self($data['rut'], $data['nombre'], $data['apellido'], $data['estudiante_rut'], $data['usuario_id'], $data['email'], $data['telefono']);
        }
        return null;
    }

    public function update() {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE padretutor SET nombre = :nombre, apellido = :apellido, email = :email, telefono = :telefono, estudiante_rut = :estudiante_rut, usuario_id = :usuario_id WHERE rut = :rut");
        $stmt->execute([
            ':nombre' => $this->nombre,
            ':apellido' => $this->apellido,
            ':email' => $this->email,
            ':telefono' => $this->telefono,
            ':estudiante_rut' => $this->estudiante_rut,
            ':usuario_id' => $this->usuario_id,
            ':rut' => $this->rut
        ]);
        Database::logAccess($this->usuario_id, "Update Tutor");
    }

    public function delete() {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM padretutor WHERE rut = :rut");
        $stmt->execute([':rut' => $this->rut]);
        Database::logAccess($this->usuario_id, "Delete Tutor");
    }

    public static function getAll() {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM padretutor");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $tutores = [];
        foreach ($data as $item) {
            $tutores[] = new self($item['rut'], $item['nombre'], $item['apellido'], $item['estudiante_rut'], $item['usuario_id'], $item['email'] ?? null, $item['telefono'] ?? null);
        }
        return $tutores;
    }
}
?>