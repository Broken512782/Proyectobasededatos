<?php
// models/Usuario.php
require_once __DIR__ . '/../config/database.php';

class Usuario {
    private $usuario_id;
    private $correo;
    private $contrasena;
    private $rol_id;
    private $fecha_ultimo_cambio_password;
    private $intentos_fallidos;
    private $ultima_conexion;

    public function __construct($correo, $contrasena, $rol_id, $fecha_ultimo_cambio_password = null, $intentos_fallidos = 0, $ultima_conexion = null, $usuario_id = null) {
        $this->usuario_id = $usuario_id;
        $this->correo = $correo;
        $this->contrasena = $contrasena;
        $this->rol_id = $rol_id;
        $this->fecha_ultimo_cambio_password = $fecha_ultimo_cambio_password;
        $this->intentos_fallidos = $intentos_fallidos;
        $this->ultima_conexion = $ultima_conexion;
    }

    // Getters y Setters
    public function getUsuarioId() { return $this->usuario_id; }
    public function setUsuarioId($usuario_id) { $this->usuario_id = $usuario_id; }
    public function getCorreo() { return $this->correo; }
    public function setCorreo($correo) { $this->correo = $correo; }
    public function getContrasena() { return $this->contrasena; }
    public function setContrasena($contrasena) { $this->contrasena = $contrasena; }
    public function getRolId() { return $this->rol_id; }
    public function setRolId($rol_id) { $this->rol_id = $rol_id; }
    public function getFechaUltimoCambioPassword() { return $this->fecha_ultimo_cambio_password; }
    public function setFechaUltimoCambioPassword($fecha_ultimo_cambio_password) { $this->fecha_ultimo_cambio_password = $fecha_ultimo_cambio_password; }
    public function getIntentosFallidos() { return $this->intentos_fallidos; }
    public function setIntentosFallidos($intentos_fallidos) { $this->intentos_fallidos = $intentos_fallidos; }
    public function getUltimaConexion() { return $this->ultima_conexion; }
    public function setUltimaConexion($ultima_conexion) { $this->ultima_conexion = $ultima_conexion; }

    public function create() {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO usuario (correo, contrasena, rol_id, fecha_ultimo_cambio_password, intentos_fallidos, ultima_conexion) VALUES (:correo, :contrasena, :rol_id, :fecha_ultimo_cambio_password, :intentos_fallidos, :ultima_conexion)");
        $stmt->execute([
            ':correo' => $this->correo,
            ':contrasena' => $this->contrasena,
            ':rol_id' => $this->rol_id,
            ':fecha_ultimo_cambio_password' => $this->fecha_ultimo_cambio_password,
            ':intentos_fallidos' => $this->intentos_fallidos,
            ':ultima_conexion' => $this->ultima_conexion
        ]);
        $this->usuario_id = $db->lastInsertId();
        Database::logAccess($this->usuario_id, "Create Usuario");
    }

    public static function read($id) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM usuario WHERE usuario_id = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new self($data['correo'], $data['contrasena'], $data['rol_id'], $data['fecha_ultimo_cambio_password'], $data['intentos_fallidos'], $data['ultima_conexion'], $data['usuario_id']);
        }
        return null;
    }

    public static function readByCorreo($correo) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM usuario WHERE correo = :correo");
        $stmt->execute([':correo' => $correo]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new self($data['correo'], $data['contrasena'], $data['rol_id'], $data['fecha_ultimo_cambio_password'], $data['intentos_fallidos'], $data['ultima_conexion'], $data['usuario_id']);
        }
        return null;
    }

    public function update() {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE usuario SET correo = :correo, contrasena = :contrasena, rol_id = :rol_id, fecha_ultimo_cambio_password = :fecha_ultimo_cambio_password, intentos_fallidos = :intentos_fallidos, ultima_conexion = :ultima_conexion WHERE usuario_id = :id");
        $stmt->execute([
            ':correo' => $this->correo,
            ':contrasena' => $this->contrasena,
            ':rol_id' => $this->rol_id,
            ':fecha_ultimo_cambio_password' => $this->fecha_ultimo_cambio_password,
            ':intentos_fallidos' => $this->intentos_fallidos,
            ':ultima_conexion' => $this->ultima_conexion,
            ':id' => $this->usuario_id
        ]);
        Database::logAccess($this->usuario_id, "Update Usuario");
    }

    public function delete() {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM usuario WHERE usuario_id = :id");
        $stmt->execute([':id' => $this->usuario_id]);
        Database::logAccess($this->usuario_id, "Delete Usuario");
    }

    public static function getAll() {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM usuario");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $usuarios = [];
        foreach ($data as $item) {
            $usuarios[] = new self($item['correo'], $item['contrasena'], $item['rol_id'], $item['fecha_ultimo_cambio_password'], $item['intentos_fallidos'], $item['ultima_conexion'], $item['usuario_id']);
        }
        return $usuarios;
    }
}
?>