<?php
// php/procesar_login.php
require_once '../config/Database.php';
require_once '../classes/Usuario.php';
require_once '../classes/SessionManager.php';

// Activar depuración
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../config/Database.php';
require_once '../classes/Usuario.php';
require_once '../classes/SessionManager.php';



// Inicializar sesión
SessionManager::iniciarSesion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validar datos
    if (empty($correo) || empty($password)) {
        SessionManager::mostrarMensaje('error', 'Por favor complete todos los campos');
        header('Location: ../public/login.php');
        exit();
    }
    
    try {
        // Conectar a la base de datos
        $database = new Database();
        $db = $database->conectar();
        
        // Crear instancia de usuario
        $usuario = new Usuario($db);
        
        // Intentar autenticar
        if ($usuario->autenticar($correo, $password)) {
            // Login exitoso
            SessionManager::login($usuario);

            // Redirigir según el rol
            if ($usuario->rol === 'administrador') {
                header('Location: ../admin/dashboard.php');
            } else {
                header('Location: ../views/index.html');
            }
            exit();
        } else {
            // Credenciales incorrectas
            SessionManager::mostrarMensaje('error', 'Correo o contraseña incorrectos');
            header('Location: ../public/login.php');
            exit();
        }
        
    } catch (Exception $e) {
        error_log("Error en login: " . $e->getMessage());
        SessionManager::mostrarMensaje('error', 'Error interno del servidor');
        header('Location: ../public/login.php');
        exit();
    }
} else {
    // Método no permitido
    header('Location: ../public/login.php');
    exit();
}
?>