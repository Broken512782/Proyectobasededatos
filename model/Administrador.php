<?php
// models/Administrador.php
require_once __DIR__ . '/Persona.php';

class Administrador extends Persona {
    private $administrador_id;
    private $usuario_id;

    public function __construct($administrador_id, $rut, $nombre, $apellido, $usuario_id, $email = null, $telefono = null) {
        parent::__construct($rut, $nombre, $apellido, $email, $telefono);
        $this->administrador_id = $administrador_id;
        $this->usuario_id = $usuario_id;
    }

    // Getters y Setters adicionales
    public function getAdministradorId() { return $this->administrador_id; }
    public function setAdministradorId($administrador_id) { $this->administrador_id = $administrador_id; }
    public function getUsuarioId() { return $this->usuario_id; }
    public function setUsuarioId($usuario_id) { $this->usuario_id = $usuario_id; }

    public function create() {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO administrador (rut, nombre, apellido, usuario_id) VALUES (:rut, :nombre, :apellido, :usuario_id)");
        $stmt->execute([
            ':rut' => $this->rut,
            ':nombre' => $this->nombre,
            ':apellido' => $this->apellido,
            ':usuario_id' => $this->usuario_id
        ]);
        $this->administrador_id = $db->lastInsertId();
        Database::logAccess($this->usuario_id, "Create Administrador");
    }

    public static function read($id) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM administrador WHERE administrador_id = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new self($data['administrador_id'], $data['rut'], $data['nombre'], $data['apellido'], $data['usuario_id'], $data['email'] ?? null, $data['telefono'] ?? null);
        }
        return null;
    }

    public function update() {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE administrador SET rut = :rut, nombre = :nombre, apellido = :apellido, usuario_id = :usuario_id WHERE administrador_id = :id");
        $stmt->execute([
            ':rut' => $this->rut,
            ':nombre' => $this->nombre,
            ':apellido' => $this->apellido,
            ':usuario_id' => $this->usuario_id,
            ':id' => $this->administrador_id
        ]);
        Database::logAccess($this->usuario_id, "Update Administrador");
    }

    public function delete() {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM administrador WHERE administrador_id = :id");
        $stmt->execute([':id' => $this->administrador_id]);
        Database::logAccess($this->usuario_id, "Delete Administrador");
    }

    public static function getAll() {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM administrador");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $administradores = [];
        foreach ($data as $item) {
            $administradores[] = new self($item['administrador_id'], $item['rut'], $item['nombre'], $item['apellido'], $item['usuario_id'], $item['email'] ?? null, $item['telefono'] ?? null);
        }
        return $administradores;
    }
}
?>