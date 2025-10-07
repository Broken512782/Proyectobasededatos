<?php
// models/Categoria.php
require_once __DIR__ . '/../config/database.php';

class Categoria {
    private $categoria_id;
    private $nombre;

    public function __construct($nombre, $categoria_id = null) {
        $this->categoria_id = $categoria_id;
        $this->nombre = $nombre;
    }

    // Getters y Setters
    public function getCategoriaId() { return $this->categoria_id; }
    public function setCategoriaId($categoria_id) { $this->categoria_id = $categoria_id; }
    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }

    public function create() {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO categoria (nombre) VALUES (:nombre)");
        $stmt->execute([
            ':nombre' => $this->nombre
        ]);
        $this->categoria_id = $db->lastInsertId();
        Database::logAccess(0, "Create Categoria");
    }

    public static function read($id) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM categoria WHERE categoria_id = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new self($data['nombre'], $data['categoria_id']);
        }
        return null;
    }

    public function update() {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE categoria SET nombre = :nombre WHERE categoria_id = :id");
        $stmt->execute([
            ':nombre' => $this->nombre,
            ':id' => $this->categoria_id
        ]);
        Database::logAccess(0, "Update Categoria");
    }

    public function delete() {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM categoria WHERE categoria_id = :id");
        $stmt->execute([':id' => $this->categoria_id]);
        Database::logAccess(0, "Delete Categoria");
    }

    public static function getAll() {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM categoria");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $categorias = [];
        foreach ($data as $item) {
            $categorias[] = new self($item['nombre'], $item['categoria_id']);
        }
        return $categorias;
    }
}
?>