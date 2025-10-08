<?php
// filepath: php/procesar_registro.php
require_once '../config/Database.php';
require_once '../classes/Usuario.php';
require_once '../classes/SessionManager.php';

SessionManager::iniciarSesion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmar_password = $_POST['confirmar_password'] ?? '';
    $rol = $_POST['rol'] ?? 'usuario';

    // Validación básica
    if (empty($nombre) || empty($correo) || empty($password) || empty($confirmar_password)) {
        SessionManager::mostrarMensaje('error', 'Por favor completa todos los campos');
        header('Location: ../public/registro.php');
        exit();
    }

    if ($password !== $confirmar_password) {
        SessionManager::mostrarMensaje('error', 'Las contraseñas no coinciden');
        header('Location: ../public/registro.php');
        exit();
    }

    if (strlen($password) < 6) {
        SessionManager::mostrarMensaje('error', 'La contraseña debe tener al menos 6 caracteres');
        header('Location: ../public/registro.php');
        exit();
    }

    $database = new Database();
    $db = $database->conectar();
    $usuario = new Usuario($db);

    $usuario->nombre = $nombre;
    $usuario->correo = $correo;
    $usuario->password = $password;
    $usuario->rol = $rol;

    if ($usuario->correoExiste()) {
        SessionManager::mostrarMensaje('error', 'El correo ya está registrado');
        header('Location: ../public/registro.php');
        exit();
    }

    if ($usuario->crear()) {
        SessionManager::mostrarMensaje('success', 'Registro exitoso. Ahora puedes iniciar sesión.');
        header('Location: ../public/login.php');
        exit();
    } else {
        SessionManager::mostrarMensaje('error', 'Error al registrar usuario');
        header('Location: ../public/registro.php');
        exit();
    }
} else {
    header('Location: ../public/registro.php');
    exit();
}
?>