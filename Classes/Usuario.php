<?php
// classes/Usuario.php
class Usuario {
    private $conn;
    private $tabla = "usuarios";

    public $id;
    public $nombre;
    public $correo;
    public $password;
    public $rol;
    public $fecha_registro;
    public $activo;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Crear usuario
    public function crear() {
        $query = "INSERT INTO " . $this->tabla . " (nombre, correo, password, rol) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        
        // Hash de la contraseña para seguridad
        $hashed_password = password_hash($this->password, PASSWORD_DEFAULT);
        
        $stmt->bind_param("ssss", $this->nombre, $this->correo, $hashed_password, $this->rol);
        
        if ($stmt->execute()) {
            $this->id = $this->conn->insert_id;
            return true;
        }
        return false;
    }

    // Leer todos los usuarios
    public function leer() {
        $query = "SELECT * FROM " . $this->tabla . " WHERE activo = 1 ORDER BY fecha_registro DESC";
        $result = $this->conn->query($query);
        return $result;
    }

    // Leer usuario por ID
    public function leerUno() {
        $query = "SELECT * FROM " . $this->tabla . " WHERE id = ? AND activo = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $this->id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if ($row) {
            $this->nombre = $row['nombre'];
            $this->correo = $row['correo'];
            $this->password = $row['password'];
            $this->rol = $row['rol'];
            $this->fecha_registro = $row['fecha_registro'];
            $this->activo = $row['activo'];
            return true;
        }
        return false;
    }

    // Actualizar usuario
    public function actualizar() {
        $query = "UPDATE " . $this->tabla . " SET nombre = ?, correo = ?, rol = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sssi", $this->nombre, $this->correo, $this->rol, $this->id);
        
        return $stmt->execute();
    }

    // Actualizar contraseña
    public function actualizarPassword() {
        $query = "UPDATE " . $this->tabla . " SET password = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        
        $hashed_password = password_hash($this->password, PASSWORD_DEFAULT);
        $stmt->bind_param("si", $hashed_password, $this->id);
        
        return $stmt->execute();
    }

    // Eliminar usuario (soft delete)
    public function eliminar() {
        $query = "DELETE FROM " . $this->tabla . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $this->id);
        
        return $stmt->execute();
    }

    // Autenticar usuario
    public function autenticar($correo, $password) {
        $query = "SELECT * FROM " . $this->tabla . " WHERE correo = ? AND activo = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if ($row && ($password === $row['password'] || password_verify($password, $row['password']))) {
            $this->id = $row['id'];
            $this->nombre = $row['nombre'];
            $this->correo = $row['correo'];
            $this->rol = $row['rol'];
            $this->fecha_registro = $row['fecha_registro'];
            return true;
        }
        return false;
    }

    // Verificar si el correo ya existe
    public function correoExiste() {
        $query = "SELECT id FROM " . $this->tabla . " WHERE correo = ? AND activo = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $this->correo);
        $stmt->execute();
        
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }

    // Contar total de usuarios
    public function contarUsuarios() {
        $query = "SELECT COUNT(*) as total FROM " . $this->tabla . " WHERE activo = 1";
        $result = $this->conn->query($query);
        $row = $result->fetch_assoc();
        return $row['total'];
    }
}