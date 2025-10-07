<?php
// models/Estudiante.php
require_once __DIR__ . '/Persona.php';

class Estudiante extends Persona {
    private $fecha_nacimiento;
    private $genero;
    private $direccion;
    private $usuario_id;

    public function __construct($rut, $nombre, $apellido, $fecha_nacimiento, $genero, $direccion, $usuario_id, $email = null, $telefono = null) {
        parent::__construct($rut, $nombre, $apellido, $email, $telefono);
        $this->fecha_nacimiento = $fecha_nacimiento;
        $this->genero = $genero;
        $this->direccion = $direccion;
        $this->usuario_id = $usuario_id;
    }

    // Getters y Setters adicionales
    public function getFechaNacimiento() { return $this->fecha_nacimiento; }
    public function setFechaNacimiento($fecha_nacimiento) { $this->fecha_nacimiento = $fecha_nacimiento; }
    public function getGenero() { return $this->genero; }
    public function setGenero($genero) { $this->genero = $genero; }
    public function getDireccion() { return $this->direccion; }
    public function setDireccion($direccion) { $this->direccion = $direccion; }
    public function getUsuarioId() { return $this->usuario_id; }
    public function setUsuarioId($usuario_id) { $this->usuario_id = $usuario_id; }

    public function create() {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO estudiante (rut, nombre, apellido, fecha_nacimiento, genero, direccion, email, telefono, usuario_id) VALUES (:rut, :nombre, :apellido, :fecha_nacimiento, :genero, :direccion, :email, :telefono, :usuario_id)");
        $stmt->execute([
            ':rut' => $this->rut,
            ':nombre' => $this->nombre,
            ':apellido' => $this->apellido,
            ':fecha_nacimiento' => $this->fecha_nacimiento,
            ':genero' => $this->genero,
            ':direccion' => $this->direccion,
            ':email' => $this->email,
            ':telefono' => $this->telefono,
            ':usuario_id' => $this->usuario_id
        ]);
        Database::logAccess($this->usuario_id, "Create Estudiante");
    }

    public static function read($rut) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM estudiante WHERE rut = :rut");
        $stmt->execute([':rut' => $rut]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new self($data['rut'], $data['nombre'], $data['apellido'], $data['fecha_nacimiento'], $data['genero'], $data['direccion'], $data['usuario_id'], $data['email'], $data['telefono']);
        }
        return null;
    }

    public function update() {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE estudiante SET nombre = :nombre, apellido = :apellido, fecha_nacimiento = :fecha_nacimiento, genero = :genero, direccion = :direccion, email = :email, telefono = :telefono, usuario_id = :usuario_id WHERE rut = :rut");
        $stmt->execute([
            ':nombre' => $this->nombre,
            ':apellido' => $this->apellido,
            ':fecha_nacimiento' => $this->fecha_nacimiento,
            ':genero' => $this->genero,
            ':direccion' => $this->direccion,
            ':email' => $this->email,
            ':telefono' => $this->telefono,
            ':usuario_id' => $this->usuario_id,
            ':rut' => $this->rut
        ]);
        Database::logAccess($this->usuario_id, "Update Estudiante");
    }

    public function delete() {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM estudiante WHERE rut = :rut");
        $stmt->execute([':rut' => $this->rut]);
        Database::logAccess($this->usuario_id, "Delete Estudiante");
    }

    public static function getAll() {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM estudiante");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $estudiantes = [];
        foreach ($data as $item) {
            $estudiantes[] = new self($item['rut'], $item['nombre'], $item['apellido'], $item['fecha_nacimiento'], $item['genero'], $item['direccion'], $item['usuario_id'], $item['email'] ?? null, $item['telefono'] ?? null);
        }
        return $estudiantes;
    }
}
?>