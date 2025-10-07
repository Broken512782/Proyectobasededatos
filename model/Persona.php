<?php
// models/Persona.php
require_once __DIR__ . '/../config/database.php';

abstract class Persona {
    protected $rut;
    protected $nombre;
    protected $apellido;
    protected $email;
    protected $telefono;

    public function __construct($rut, $nombre, $apellido, $email = null, $telefono = null) {
        $this->rut = $rut;
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->email = $email;
        $this->telefono = $telefono;
    }

    // Getters y Setters
    public function getRut() { return $this->rut; }
    public function setRut($rut) { $this->rut = $rut; }
    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function getApellido() { return $this->apellido; }
    public function setApellido($apellido) { $this->apellido = $apellido; }
    public function getEmail() { return $this->email; }
    public function setEmail($email) { $this->email = $email; }
    public function getTelefono() { return $this->telefono; }
    public function setTelefono($telefono) { $this->telefono = $telefono; }

    // Métodos CRUD abstractos
    abstract public function create();
    abstract public static function read($id);
    abstract public function update();
    abstract public function delete();
    abstract public static function getAll();
}
?>