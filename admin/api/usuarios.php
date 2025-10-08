<?php
// admin/api/usuarios.php
header('Content-Type: application/json');
require_once '../../config/Database.php';
require_once '../../classes/Usuario.php';
require_once '../../classes/SessionManager.php';

// Verificar que sea administrador
SessionManager::redirigirSiNoEsAdmin();

$database = new Database();
$db = $database->conectar();
$usuario = new Usuario($db);

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

try {
    switch($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                // Obtener un usuario específico
                $usuario->id = $_GET['id'];
                if ($usuario->leerUno()) {
                    echo json_encode([
                        'success' => true,
                        'data' => [
                            'id' => $usuario->id,
                            'nombre' => $usuario->nombre,
                            'correo' => $usuario->correo,
                            'rol' => $usuario->rol,
                            'fecha_registro' => $usuario->fecha_registro,
                            'activo' => $usuario->activo
                        ]
                    ]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
                }
            } else {
                // Obtener todos los usuarios
                $result = $usuario->leer();
                $usuarios = [];
                
                while ($row = $result->fetch_assoc()) {
                    $usuarios[] = $row;
                }
                
                echo json_encode([
                    'success' => true,
                    'data' => $usuarios,
                    'total' => count($usuarios)
                ]);
            }
            break;

        case 'POST':
            // Crear nuevo usuario
            $usuario->nombre = $input['nombre'] ?? '';
            $usuario->correo = $input['correo'] ?? '';
            $usuario->password = $input['password'] ?? '';
            $usuario->rol = $input['rol'] ?? 'usuario';
            
            // Validaciones
            if (empty($usuario->nombre) || empty($usuario->correo) || empty($usuario->password)) {
                throw new Exception('Todos los campos son requeridos');
            }
            
            if ($usuario->correoExiste()) {
                throw new Exception('El correo electrónico ya está registrado');
            }
            
            if ($usuario->crear()) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Usuario creado correctamente',
                    'id' => $usuario->id
                ]);
            } else {
                throw new Exception('Error al crear el usuario');
            }
            break;

        case 'PUT':
            // Actualizar usuario
            $usuario->id = $input['id'] ?? '';
            $usuario->nombre = $input['nombre'] ?? '';
            $usuario->correo = $input['correo'] ?? '';
            $usuario->rol = $input['rol'] ?? 'usuario';
            
            if (empty($usuario->id) || empty($usuario->nombre) || empty($usuario->correo)) {
                throw new Exception('Datos incompletos');
            }
            
            if ($usuario->actualizar()) {
                // Si se proporcionó nueva contraseña, actualizarla
                if (!empty($input['password'])) {
                    $usuario->password = $input['password'];
                    $usuario->actualizarPassword();
                }
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Usuario actualizado correctamente'
                ]);
            } else {
                throw new Exception('Error al actualizar el usuario');
            }
            break;

        case 'DELETE':
            // Eliminar usuario (soft delete)
            $usuario->id = $input['id'] ?? $_GET['id'] ?? '';
            
            if (empty($usuario->id)) {
                throw new Exception('ID de usuario requerido');
            }
            
            // No permitir eliminar al propio usuario administrador
            if ($usuario->id == SessionManager::obtenerUsuarioId()) {
                throw new Exception('No puedes eliminar tu propia cuenta');
            }
            
            if ($usuario->eliminar()) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Usuario eliminado correctamente'
                ]);
            } else {
                throw new Exception('Error al eliminar el usuario');
            }
            break;

        default:
            throw new Exception('Método no permitido');
    }
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>