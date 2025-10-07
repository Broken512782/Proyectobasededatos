<?php
// models/Curso.php
require_once __DIR__ . '/../config/database.php';

class Curso {
    private $curso_id;
    private $titulo;
    private $descripcion;
    private $categoria_id;

    public function __construct($titulo, $descripcion, $categoria_id, $curso_id = null) {
        $this->curso_id = $curso_id;
        $this->titulo = $titulo;
        $this->descripcion = $descripcion;
        $this->categoria_id = $categoria_id;
    }

    // Getters y Setters
    public function getCursoId() { return $this->curso_id; }
    public function setCursoId($curso_id) { $this->curso_id = $curso_id; }
    public function getTitulo() { return $this->titulo; }
    public function setTitulo($titulo) { $this->titulo = $titulo; }
    public function getDescripcion() { return $this->descripcion; }
    public function setDescripcion($descripcion) { $this->descripcion = $descripcion; }
    public function getCategoriaId() { return $this->categoria_id; }
    public function setCategoriaId($categoria_id) { $this->categoria_id = $categoria_id; }

    public function create() {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO curso (titulo, descripcion, categoria_id) VALUES (:titulo, :descripcion, :categoria_id)");
        $stmt->execute([
            ':titulo' => $this->titulo,
            ':descripcion' => $this->descripcion,
            ':categoria_id' => $this->categoria_id
        ]);
        $this->curso_id = $db->lastInsertId();
        Database::logAccess(0, "Create Curso");
    }

    public static function read($id) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM curso WHERE curso_id = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new self($data['titulo'], $data['descripcion'], $data['categoria_id'], $data['curso_id']);
        }
        return null;
    }

    public function update() {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE curso SET titulo = :titulo, descripcion = :descripcion, categoria_id = :categoria_id WHERE curso_id = :id");
        $stmt->execute([
            ':titulo' => $this->titulo,
            ':descripcion' => $this->descripcion,
            ':categoria_id' => $this->categoria_id,
            ':id' => $this->curso_id
        ]);
        Database::logAccess(0, "Update Curso");
    }

    public function delete() {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM curso WHERE curso_id = :id");
        $stmt->execute([':id' => $this->curso_id]);
        Database::logAccess(0, "Delete Curso");
    }

    public static function getAll() {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM curso");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $cursos = [];
        foreach ($data as $item) {
            $cursos[] = new self($item['titulo'], $item['descripcion'], $item['categoria_id'], $item['curso_id']);
        }
        return $cursos;
    }
}
?>