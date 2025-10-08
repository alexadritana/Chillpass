<?php
// admin/api/cursos.php
header('Content-Type: application/json');
require_once '../../config/Database.php';
require_once '../../classes/Curso.php';
require_once '../../classes/SessionManager.php';

// Verificar que sea administrador
SessionManager::redirigirSiNoEsAdmin();

$database = new Database();
$db = $database->conectar();
$curso = new Curso($db);

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

try {
    switch($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                // Obtener un curso específico
                $curso->id = $_GET['id'];
                if ($curso->leerUno()) {
                    echo json_encode([
                        'success' => true,
                        'data' => [
                            'id' => $curso->id,
                            'nombre' => $curso->nombre,
                            'descripcion' => $curso->descripcion,
                            'creditos' => $curso->creditos,
                            'fecha_creacion' => $curso->fecha_creacion,
                            'activo' => $curso->activo
                        ]
                    ]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Curso no encontrado']);
                }
            } else if (isset($_GET['buscar'])) {
                // Buscar cursos
                $result = $curso->buscar($_GET['buscar']);
                $cursos = [];
                
                while ($row = $result->fetch_assoc()) {
                    $cursos[] = $row;
                }
                
                echo json_encode([
                    'success' => true,
                    'data' => $cursos,
                    'total' => count($cursos)
                ]);
            } else {
                // Obtener todos los cursos
                $result = $curso->leer();
                $cursos = [];
                
                while ($row = $result->fetch_assoc()) {
                    $cursos[] = $row;
                }
                
                echo json_encode([
                    'success' => true,
                    'data' => $cursos,
                    'total' => count($cursos)
                ]);
            }
            break;

        case 'POST':
            // Crear nuevo curso
            $curso->nombre = $input['nombre'] ?? '';
            $curso->descripcion = $input['descripcion'] ?? '';
            $curso->creditos = $input['creditos'] ?? 0;
            
            // Validaciones
            if (empty($curso->nombre)) {
                throw new Exception('El nombre del curso es requerido');
            }
            
            if ($curso->creditos < 1 || $curso->creditos > 10) {
                throw new Exception('Los créditos deben estar entre 1 y 10');
            }
            
            if ($curso->crear()) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Curso creado correctamente',
                    'id' => $curso->id
                ]);
            } else {
                throw new Exception('Error al crear el curso');
            }
            break;

        case 'PUT':
            // Actualizar curso
            $curso->id = $input['id'] ?? '';
            $curso->nombre = $input['nombre'] ?? '';
            $curso->descripcion = $input['descripcion'] ?? '';
            $curso->creditos = $input['creditos'] ?? 0;
            
            if (empty($curso->id) || empty($curso->nombre)) {
                throw new Exception('Datos incompletos');
            }
            
            if ($curso->creditos < 1 || $curso->creditos > 10) {
                throw new Exception('Los créditos deben estar entre 1 y 10');
            }
            
            if ($curso->actualizar()) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Curso actualizado correctamente'
                ]);
            } else {
                throw new Exception('Error al actualizar el curso');
            }
            break;

        case 'DELETE':
            // Eliminar curso (soft delete)
            $curso->id = $input['id'] ?? $_GET['id'] ?? '';
            
            if (empty($curso->id)) {
                throw new Exception('ID de curso requerido');
            }
            
            if ($curso->eliminar()) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Curso eliminado correctamente'
                ]);
            } else {
                throw new Exception('Error al eliminar el curso');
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