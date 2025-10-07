<?php
// models/Reserva.php
require_once __DIR__ . '/../config/database.php';

class Reserva {
    private $reserva_id;
    private $recurso_id;
    private $fecha;
    private $hora_inicio;
    private $hora_fin;
    private $reservado_por_rut;

    public function __construct($recurso_id, $fecha, $hora_inicio, $hora_fin, $reservado_por_rut, $reserva_id = null) {
        $this->reserva_id = $reserva_id;
        $this->recurso_id = $recurso_id;
        $this->fecha = $fecha;
        $this->hora_inicio = $hora_inicio;
        $this->hora_fin = $hora_fin;
        $this->reservado_por_rut = $reservado_por_rut;
    }

    // Getters y Setters
    public function getReservaId() { return $this->reserva_id; }
    public function setReservaId($reserva_id) { $this->reserva_id = $reserva_id; }
    public function getRecursoId() { return $this->recurso_id; }
    public function setRecursoId($recurso_id) { $this->recurso_id = $recurso_id; }
    public function getFecha() { return $this->fecha; }
    public function setFecha($fecha) { $this->fecha = $fecha; }
    public function getHoraInicio() { return $this->hora_inicio; }
    public function setHoraInicio($hora_inicio) { $this->hora_inicio = $hora_inicio; }
    public function getHoraFin() { return $this->hora_fin; }
    public function setHoraFin($hora_fin) { $this->hora_fin = $hora_fin; }
    public function getReservadoPorRut() { return $this->reservado_por_rut; }
    public function setReservadoPorRut($reservado_por_rut) { $this->reservado_por_rut = $reservado_por_rut; }

    public function create() {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO reserva (recurso_id, fecha, hora_inicio, hora_fin, reservado_por_rut) VALUES (:recurso_id, :fecha, :hora_inicio, :hora_fin, :reservado_por_rut)");
        $stmt->execute([
            ':recurso_id' => $this->recurso_id,
            ':fecha' => $this->fecha,
            ':hora_inicio' => $this->hora_inicio,
            ':hora_fin' => $this->hora_fin,
            ':reservado_por_rut' => $this->reservado_por_rut
        ]);
        $this->reserva_id = $db->lastInsertId();
        Database::logAccess(0, "Create Reserva");
    }

    public static function read($id) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM reserva WHERE reserva_id = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new self($data['recurso_id'], $data['fecha'], $data['hora_inicio'], $data['hora_fin'], $data['reservado_por_rut'], $data['reserva_id']);
        }
        return null;
    }

    public function update() {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE reserva SET recurso_id = :recurso_id, fecha = :fecha, hora_inicio = :hora_inicio, hora_fin = :hora_fin, reservado_por_rut = :reservado_por_rut WHERE reserva_id = :id");
        $stmt->execute([
            ':recurso_id' => $this->recurso_id,
            ':fecha' => $this->fecha,
            ':hora_inicio' => $this->hora_inicio,
            ':hora_fin' => $this->hora_fin,
            ':reservado_por_rut' => $this->reservado_por_rut,
            ':id' => $this->reserva_id
        ]);
        Database::logAccess(0, "Update Reserva");
    }

    public function delete() {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM reserva WHERE reserva_id = :id");
        $stmt->execute([':id' => $this->reserva_id]);
        Database::logAccess(0, "Delete Reserva");
    }

    public static function getAll() {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM reserva");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $reservas = [];
        foreach ($data as $item) {
            $reservas[] = new self($item['recurso_id'], $item['fecha'], $item['hora_inicio'], $item['hora_fin'], $item['reservado_por_rut'], $item['reserva_id']);
        }
        return $reservas;
    }
}
?>