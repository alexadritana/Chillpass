<?php
// config/Database.php
class Database {
    private $host = "localhost";
    private $port = 3307;
    private $db_name = "proyecto_unidad2";
    private $username = "root";
    private $password = "";
    private $charset = "utf8mb4";
    private $conn;

    public function conectar() {
        $this->conn = null;
        
        try {
            // Crear conexión con opciones específicas para evitar el error de autenticación
            $this->conn = new mysqli();
            
            // Configurar opciones antes de conectar
            $this->conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 30);
            
            // Realizar la conexión
            $this->conn->real_connect($this->host, $this->username, $this->password, $this->db_name, $this->port);
            
            if ($this->conn->connect_error) {
                throw new Exception("Error de conexión: " . $this->conn->connect_error);
            }
            
            $this->conn->set_charset($this->charset);
            
        } catch(Exception $e) {
            error_log("Error de conexión a la base de datos: " . $e->getMessage());
            die("Error de conexión a la base de datos. Contacte al administrador.");
        }
        
        return $this->conn;
    }



    public function desconectar() {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    // Método estático para obtener una instancia de conexión
    public static function obtenerConexion() {
        $database = new Database();
        return $database->conectar();
    }

    // Método para ejecutar consultas preparadas de forma segura
    public static function ejecutarConsulta($query, $params = [], $types = "") {
        $conn = self::obtenerConexion();
        
        try {
            $stmt = $conn->prepare($query);
            
            if (!$stmt) {
                throw new Exception("Error en la preparación de la consulta: " . $conn->error);
            }
            
            if (!empty($params)) {
                $stmt->bind_param($types, ...$params);
            }
            
            $stmt->execute();
            $result = $stmt->get_result();
            
            return $result;
            
        } catch(Exception $e) {
            error_log("Error en consulta: " . $e->getMessage());
            return false;
        } finally {
            if (isset($stmt)) {
                $stmt->close();
            }
            $conn->close();
        }
    }
}