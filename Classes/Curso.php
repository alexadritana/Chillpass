<?php
// classes/Curso.php
class Curso {
    private $conn;
    private $tabla = "cursos";

    public $id;
    public $nombre;
    public $descripcion;
    public $creditos;
    public $fecha_creacion;
    public $activo;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Crear curso
    public function crear() {
        $query = "INSERT INTO " . $this->tabla . " (nombre, descripcion, creditos) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssi", $this->nombre, $this->descripcion, $this->creditos);
        
        if ($stmt->execute()) {
            $this->id = $this->conn->insert_id;
            return true;
        }
        return false;
    }

    // Leer todos los cursos
    public function leer() {
        $query = "SELECT * FROM " . $this->tabla . " WHERE activo = 1 ORDER BY fecha_creacion DESC";
        $result = $this->conn->query($query);
        return $result;
    }

    // Leer curso por ID
    public function leerUno() {
        $query = "SELECT * FROM " . $this->tabla . " WHERE id = ? AND activo = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $this->id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if ($row) {
            $this->nombre = $row['nombre'];
            $this->descripcion = $row['descripcion'];
            $this->creditos = $row['creditos'];
            $this->fecha_creacion = $row['fecha_creacion'];
            $this->activo = $row['activo'];
            return true;
        }
        return false;
    }

    // Actualizar curso
    public function actualizar() {
        $query = "UPDATE " . $this->tabla . " SET nombre = ?, descripcion = ?, creditos = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssii", $this->nombre, $this->descripcion, $this->creditos, $this->id);
        
        return $stmt->execute();
    }

    // Eliminar curso (soft delete)
    public function eliminar() {
        $query = "UPDATE " . $this->tabla . " SET activo = 0 WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $this->id);
        
        return $stmt->execute();
    }

    // Contar total de cursos
    public function contarCursos() {
        $query = "SELECT COUNT(*) as total FROM " . $this->tabla . " WHERE activo = 1";
        $result = $this->conn->query($query);
        $row = $result->fetch_assoc();
        return $row['total'];
    }

    // Buscar cursos
    public function buscar($termino) {
        $query = "SELECT * FROM " . $this->tabla . " WHERE (nombre LIKE ? OR descripcion LIKE ?) AND activo = 1";
        $stmt = $this->conn->prepare($query);
        $termino = "%{$termino}%";
        $stmt->bind_param("ss", $termino, $termino);
        $stmt->execute();
        
        return $stmt->get_result();
    }
}