<?php
// admin/dashboard.php
require_once '../config/Database.php';
require_once '../classes/Usuario.php';
require_once '../classes/Curso.php';
require_once '../classes/SessionManager.php';

// Verificar que sea administrador
SessionManager::redirigirSiNoEsAdmin();

// Verificar tiempo de sesión (opcional)
if (!SessionManager::verificarTiempoSesion(7200)) { // 2 horas
    header('Location: ../public/login.php?error=' . urlencode('Sesión expirada'));
    exit();
}

// Obtener estadísticas
try {
    $database = new Database();
    $db = $database->conectar();
    $usuario = new Usuario($db);
    $curso = new Curso($db);
    $totalUsuarios = $usuario->contarUsuarios();
    $totalCursos = $curso->contarCursos();
    $nombreAdmin = SessionManager::obtenerUsuarioNombre();
} catch (Exception $e) {
    error_log("Error en dashboard: " . $e->getMessage());
    $totalUsuarios = 0;
    $totalCursos = 0;
    $nombreAdmin = '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrativo - ChillPass</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
            --dark-color: #343a40;
            --light-color: #f8f9fa;
        }
        body {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            margin: 20px;
            height: calc(100vh - 40px);
            overflow-y: auto;
        }
        .main-content {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            margin: 20px;
            min-height: calc(100vh - 40px);
        }
        .navbar-brand {
            font-weight: bold;
            color: var(--primary-color) !important;
        }
        .nav-link {
            color: var(--dark-color);
            border-radius: 10px;
            margin: 5px 0;
            transition: all 0.3s ease;
        }
        .nav-link:hover, .nav-link.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white !important;
            transform: translateX(5px);
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .stats-card {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
        }
        .stats-icon {
            font-size: 2.5rem;
            opacity: 0.8;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 10px;
        }
        .user-info {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            padding: 10px 15px;
            color: white;
        }
        .table {
            border-radius: 10px;
            overflow: hidden;
        }

        /* ESTILOS PARA HORARIO */
        .schedule-grid {
            display: grid;
            grid-template-columns: 100px repeat(6, 1fr);
            grid-template-rows: 50px repeat(12, 60px);
            gap: 2px;
            background: #f8f9fa;
            border-radius: 10px;
            padding: 10px;
            overflow-x: auto;
        }
        .time-slot {
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border-radius: 5px;
            font-weight: bold;
            font-size: 0.9rem;
            color: #495057;
        }
        .day-header {
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary-color);
            color: white;
            border-radius: 5px;
            font-weight: bold;
            font-size: 0.9rem;
        }
        .class-slot {
            background: white;
            border-radius: 5px;
            border: 2px dashed #dee2e6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }
        .class-slot:hover {
            border-color: var(--primary-color);
            background: rgba(102, 126, 234, 0.1);
        }
        .class-item {
            background: var(--primary-color);
            color: white;
            border-radius: 5px;
            padding: 8px;
            text-align: center;
            font-size: 0.8rem;
            line-height: 1.2;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
        }
        .class-item:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .class-item strong {
            display: block;
            font-size: 0.9rem;
            margin-bottom: 2px;
        }
        .class-item small {
            display: block;
            opacity: 0.9;
        }

        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #495057;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .color-picker {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .color-options {
            display: flex;
            gap: 5px;
        }
        .color-option {
            width: 25px;
            height: 25px;
            border-radius: 50%;
            cursor: pointer;
            border: 2px solid transparent;
            transition: transform 0.2s ease;
        }
        .color-option:hover {
            transform: scale(1.1);
            border-color: #333;
        }
        .color-option.active {
            border-color: #333;
            transform: scale(1.2);
        }

        .class-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 15px;
            padding: 10px 0;
        }
        .class-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 4px solid var(--primary-color);
            transition: all 0.3s ease;
        }
        .class-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        .class-header {
            display: flex;
            justify-content: between;
            align-items: flex-start;
            margin-bottom: 10px;
        }
        .class-title {
            font-size: 1.1rem;
            font-weight: bold;
            color: #333;
            margin: 0;
        }
        .class-actions {
            display: flex;
            gap: 5px;
            margin-left: auto;
        }
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2">
                <div class="sidebar p-3">
                    <div class="navbar-brand mb-4">
                        <i class="fas fa-graduation-cap"></i> ChillPass
                        <div class="small text-muted">Panel Administrativo</div>
                    </div>
                    <nav class="nav flex-column">
                        <a class="nav-link active" href="#" onclick="mostrarSeccion('dashboard', event)">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                        <a class="nav-link" href="#" onclick="mostrarSeccion('usuarios', event)">
                            <i class="fas fa-users me-2"></i> Usuarios
                        </a>
                        <a class="nav-link" href="#" onclick="mostrarSeccion('horarios', event)">
                            <i class="fas fa-calendar-alt me-2"></i> Horarios
                        </a>
                        <a class="nav-link" href="#" onclick="mostrarSeccion('notas', event)">
                            <i class="fas fa-chart-line me-2"></i> Notas
                        </a>
                        <a class="nav-link" href="#" onclick="mostrarSeccion('asistencias', event)">
                            <i class="fas fa-user-check me-2"></i> Asistencias
                        </a>
                        <a class="nav-link" href="#" onclick="mostrarSeccion('recordatorios', event)">
                            <i class="fas fa-bell me-2"></i> Recordatorios
                        </a>
                        <hr>
                        <a class="nav-link text-danger" href="../php/logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
                        </a>
                    </nav>
                </div>
            </div>
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content p-4">
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h1 class="h3">Panel de Administración</h1>
                        <div class="user-info">
                            <i class="fas fa-user-shield me-2"></i>
                            <span class="text-black">Bienvenido, <?php echo htmlspecialchars($nombreAdmin); ?></span>
                        </div>
                    </div>

                    <!-- Dashboard Section -->
                    <div id="dashboard-section">
                        <!-- Sección de bienvenida -->
                        <div class="welcome-section mb-4" style="text-align: center; padding: 2rem; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 15px; color: white;">
                            <h2>¡Bienvenido a CHILLPASS!</h2>
                            <p style="margin: 0.5rem 0;">Organiza tu vida estudiantil de manera eficiente</p>
                            <p style="margin: 0;">Consulta tu horario, notas, asistencia y mantente al día con tus recordatorios.</p>
                        </div>

                        <!-- Cards del dashboard -->
                        <div class="row g-4">
                            <div class="col-md-6 col-lg-3">
                                <div class="card h-100" style="cursor: pointer;" onclick="mostrarSeccion('horarios', event)">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h5 class="card-title mb-0">Horarios</h5>
                                            <div style="color: #667eea;">
                                                <i class="fas fa-calendar-alt fa-2x"></i>
                                            </div>
                                        </div>
                                        <p class="card-text">
                                            Consulta tus horarios de clases y actividades programadas. 
                                            Mantente organizado y nunca te pierdas una clase importante.
                                        </p>
                                        <div class="mt-3">
                                            <small class="text-muted">Próxima clase: Matemáticas - 10:00 AM</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-lg-3">
                                <div class="card h-100" style="cursor: pointer;" onclick="mostrarSeccion('notas', event)">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h5 class="card-title mb-0">Notas</h5>
                                            <div style="color: #28a745;">
                                                <i class="fas fa-chart-line fa-2x"></i>
                                            </div>
                                        </div>
                                        <p class="card-text">
                                            Revisa tus calificaciones y progreso académico. 
                                            Mantén un seguimiento de tu rendimiento en cada materia.
                                        </p>
                                        <div class="mt-3">
                                            <small class="text-muted">Promedio general: 8.5/10</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-lg-3">
                                <div class="card h-100" style="cursor: pointer;" onclick="mostrarSeccion('asistencias', event)">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h5 class="card-title mb-0">Asistencias</h5>
                                            <div style="color: #ffc107;">
                                                <i class="fas fa-user-check fa-2x"></i>
                                            </div>
                                        </div>
                                        <p class="card-text">
                                            Controla tu asistencia a clases y actividades. 
                                            Mantén un registro de tu puntualidad y participación.
                                        </p>
                                        <div class="mt-3">
                                            <small class="text-muted">Asistencia: 92%</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-lg-3">
                                <div class="card h-100" style="cursor: pointer;" onclick="mostrarSeccion('recordatorios', event)">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h5 class="card-title mb-0">Recordatorios</h5>
                                            <div style="color: #17a2b8;">
                                                <i class="fas fa-bell fa-2x"></i>
                                            </div>
                                        </div>
                                        <p class="card-text">
                                            Gestiona tus recordatorios y tareas pendientes. 
                                            Nunca olvides una fecha importante o entrega.
                                        </p>
                                        <div class="mt-3">
                                            <small class="text-muted">5 recordatorios pendientes</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Usuarios Section -->
                    <div id="usuarios-section" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2><i class="fas fa-users me-2"></i>Gestión de Usuarios</h2>
                            <button class="btn btn-primary" onclick="mostrarModalUsuario()">
                                <i class="fas fa-plus me-2"></i>Nuevo Usuario
                            </button>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <div id="tabla-usuarios-container">
                                    <!-- Se carga dinámicamente vía AJAX -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Horarios Section -->
                    <div id="horarios-section" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2><i class="fas fa-calendar-alt me-2"></i>Horarios de Clases</h2>
                        </div>

                        <!-- Formulario y Horario en dos columnas -->
                        <div class="row g-4">
                            <!-- Formulario para agregar clases -->
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="card-title mb-0">
                                            <i class="fas fa-plus me-2"></i>Nueva Clase
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <form id="class-form">
                                            <div class="form-group">
                                                <label for="class-name">Materia:</label>
                                                <input type="text" id="class-name" placeholder="Nombre de la materia..." required>
                                            </div>
                                            <div class="form-group">
                                                <label for="class-professor">Profesor:</label>
                                                <input type="text" id="class-professor" placeholder="Nombre del profesor..." required>
                                            </div>
                                            <div class="form-group">
                                                <label for="class-room">Aula:</label>
                                                <input type="text" id="class-room" placeholder="Número de aula..." required>
                                            </div>
                                            <div class="form-group">
                                                <label for="class-day">Día:</label>
                                                <select id="class-day" required>
                                                    <option value="">Selecciona un día</option>
                                                    <option value="Lunes">Lunes</option>
                                                    <option value="Martes">Martes</option>
                                                    <option value="Miércoles">Miércoles</option>
                                                    <option value="Jueves">Jueves</option>
                                                    <option value="Viernes">Viernes</option>
                                                    <option value="Sábado">Sábado</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="class-start-time">Hora de Inicio:</label>
                                                <input type="time" id="class-start-time" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="class-end-time">Hora de Fin:</label>
                                                <input type="time" id="class-end-time" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="class-color">Color:</label>
                                                <div class="color-picker">
                                                    <input type="color" id="class-color" value="#007bff">
                                                    <div class="color-options">
                                                        <div class="color-option" data-color="#007bff" style="background-color: #007bff;"></div>
                                                        <div class="color-option" data-color="#28a745" style="background-color: #28a745;"></div>
                                                        <div class="color-option" data-color="#dc3545" style="background-color: #dc3545;"></div>
                                                        <div class="color-option" data-color="#ffc107" style="background-color: #ffc107;"></div>
                                                        <div class="color-option" data-color="#17a2b8" style="background-color: #17a2b8;"></div>
                                                        <div class="color-option" data-color="#6f42c1" style="background-color: #6f42c1;"></div>
                                                        <div class="color-option" data-color="#fd7e14" style="background-color: #fd7e14;"></div>
                                                        <div class="color-option" data-color="#e83e8c" style="background-color: #e83e8c;"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="fas fa-plus me-2"></i> Agregar Clase
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Horario semanal -->
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-header bg-info text-white">
                                        <h5 class="card-title mb-0">
                                            <i class="fas fa-calendar-alt me-2"></i>Horario Semanal
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div id="schedule-grid" class="schedule-grid">
                                            <!-- El horario se generará aquí dinámicamente -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Lista de clases -->
                        <div class="card mt-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-list me-2"></i>Todas las Clases
                                </h5>
                            </div>
                            <div class="card-body">
                                <div id="class-list" class="class-list">
                                    <!-- Las clases se agregarán aquí dinámicamente -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notas Section -->
                    <div id="notas-section" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2><i class="fas fa-chart-line me-2"></i>Mis Calificaciones</h2>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h4>📊 Progreso Académico</h4>
                                <p>Revisa tus calificaciones y rendimiento por materia...</p>
                                <div class="alert alert-success">
                                    <i class="fas fa-trophy me-2"></i>
                                    Promedio actual: <strong>8.5/10</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Asistencias Section -->
                    <div id="asistencias-section" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2><i class="fas fa-user-check me-2"></i>Control de Asistencia</h2>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h4>✅ Registro de Asistencias</h4>
                                <p>Controla tu puntualidad y participación en clases...</p>
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Asistencia actual: <strong>92%</strong> - ¡Mantén el buen ritmo!
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recordatorios Section -->
                    <div id="recordatorios-section" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2><i class="fas fa-bell me-2"></i>Mis Recordatorios</h2>
                            <button class="btn btn-primary" onclick="alert('Próximamente: Agregar recordatorio')">
                                <i class="fas fa-plus me-2"></i>Nuevo Recordatorio
                            </button>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h4>🔔 Tareas Pendientes</h4>
                                <p>Gestiona tus recordatorios y nunca olvides una fecha importante...</p>
                                <div class="alert alert-primary">
                                    <i class="fas fa-bell me-2"></i>
                                    Tienes <strong>5 recordatorios pendientes</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                </div> <!-- Fin main-content -->
            </div>
        </div>
    </div>

    <!-- Modal Usuario -->
    <div class="modal fade" id="modalUsuario" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalUsuarioTitulo">Nuevo Usuario</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formUsuario">
                    <div class="modal-body">
                        <input type="hidden" id="usuario_id" name="id">
                        <div class="mb-3">
                            <label for="usuario_nombre" class="form-label">
                                <i class="fas fa-user me-2"></i>Nombre Completo
                            </label>
                            <input type="text" class="form-control" id="usuario_nombre" name="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="usuario_correo" class="form-label">
                                <i class="fas fa-envelope me-2"></i>Correo Electrónico
                            </label>
                            <input type="email" class="form-control" id="usuario_correo" name="correo" required>
                        </div>
                        <div class="mb-3">
                            <label for="usuario_password" class="form-label">
                                <i class="fas fa-lock me-2"></i>Contraseña
                            </label>
                            <input type="password" class="form-control" id="usuario_password" name="password">
                            <small class="form-text text-muted">Deje en blanco para mantener la contraseña actual (solo edición)</small>
                        </div>
                        <div class="mb-3">
                            <label for="usuario_rol" class="form-label">
                                <i class="fas fa-user-tag me-2"></i>Rol
                            </label>
                            <select class="form-select" id="usuario_rol" name="rol" required>
                                <option value="usuario">Usuario</option>
                                <option value="administrador">Administrador</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let usuarioActual = null;
        let classes = [];
        let editingClass = null;

        function mostrarSeccion(seccion, event) {
            // Ocultar todas las secciones
            document.getElementById('dashboard-section').style.display = 'none';
            document.getElementById('usuarios-section').style.display = 'none';
            document.getElementById('horarios-section').style.display = 'none';
            document.getElementById('notas-section').style.display = 'none';
            document.getElementById('asistencias-section').style.display = 'none';
            document.getElementById('recordatorios-section').style.display = 'none';
            
            // Mostrar la sección seleccionada
            document.getElementById(seccion + '-section').style.display = 'block';
            
            // Actualizar navegación activa
            document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));
            if(event) event.target.classList.add('active');
            
            // Cargar datos según la sección
            if(seccion === 'usuarios') {
                cargarUsuarios();
            } else if(seccion === 'horarios') {
                initSchedule();
                renderClassList();
            }
        }

        // ====== FUNCIONES PARA HORARIOS ======
        function initSchedule() {
            generateScheduleGrid();
            loadClasses();
        }

        function generateScheduleGrid() {
            const scheduleGrid = document.getElementById('schedule-grid');
            const days = ['', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
            const times = [
                '07:00', '08:00', '09:00', '10:00', '11:00', '12:00',
                '13:00', '14:00', '15:00', '16:00', '17:00', '18:00'
            ];

            scheduleGrid.innerHTML = '';

            // Headers de días
            days.forEach(day => {
                const dayElement = document.createElement('div');
                dayElement.className = day === '' ? 'time-slot' : 'day-header';
                dayElement.textContent = day;
                scheduleGrid.appendChild(dayElement);
            });

            // Generar grid de horarios
            times.forEach(time => {
                // Columna de tiempo
                const timeSlot = document.createElement('div');
                timeSlot.className = 'time-slot';
                timeSlot.textContent = time;
                scheduleGrid.appendChild(timeSlot);

                // Slots para cada día
                for (let i = 1; i < days.length; i++) {
                    const slot = document.createElement('div');
                    slot.className = 'class-slot';
                    slot.dataset.day = days[i];
                    slot.dataset.time = time;
                    slot.textContent = 'Libre';
                    scheduleGrid.appendChild(slot);
                }
            });
        }

        function loadClasses() {
            // Cargar desde localStorage
            const savedClasses = localStorage.getItem('chillpass_classes');
            if (savedClasses) {
                classes = JSON.parse(savedClasses);
                renderSchedule();
                renderClassList();
            }
        }

        function saveClasses() {
            localStorage.setItem('chillpass_classes', JSON.stringify(classes));
        }

        function renderSchedule() {
            // Limpiar slots existentes
            document.querySelectorAll('.class-slot').forEach(slot => {
                slot.innerHTML = 'Libre';
                slot.className = 'class-slot';
            });

            classes.forEach(classItem => {
                const slot = document.querySelector(`[data-day="${classItem.day}"][data-time="${classItem.startTime}"]`);
                if (slot) {
                    slot.innerHTML = `
                        <strong>${classItem.name}</strong>
                        <small>${classItem.professor}</small>
                        <small>Aula: ${classItem.room}</small>
                    `;
                    slot.className = 'class-item';
                    slot.style.backgroundColor = classItem.color;
                    slot.onclick = () => editClass(classItem.id);
                }
            });
        }

        function renderClassList() {
            const classList = document.getElementById('class-list');
            if (classes.length === 0) {
                classList.innerHTML = '<p class="text-center text-muted">No hay clases programadas</p>';
                return;
            }

            const sortedClasses = [...classes].sort((a, b) => {
                const dayOrder = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
                const dayDiff = dayOrder.indexOf(a.day) - dayOrder.indexOf(b.day);
                if (dayDiff !== 0) return dayDiff;
                return a.startTime.localeCompare(b.startTime);
            });

            classList.innerHTML = sortedClasses.map(classItem => `
                <div class="class-card" style="border-left-color: ${classItem.color}">
                    <div class="class-header">
                        <h6 class="class-title">${classItem.name}</h6>
                        <div class="class-actions">
                            <button class="btn btn-sm btn-outline-primary" onclick="editClass(${classItem.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteClass(${classItem.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    <p class="mb-2"><strong>Profesor:</strong> ${classItem.professor}</p>
                    <p class="mb-2"><strong>Aula:</strong> ${classItem.room}</p>
                    <p class="mb-2"><strong>Horario:</strong> ${classItem.day} de ${classItem.startTime} a ${classItem.endTime}</p>
                </div>
            `).join('');
        }

        function editClass(id) {
            editingClass = classes.find(c => c.id === id);
            if (editingClass) {
                document.getElementById('class-name').value = editingClass.name;
                document.getElementById('class-professor').value = editingClass.professor;
                document.getElementById('class-room').value = editingClass.room;
                document.getElementById('class-day').value = editingClass.day;
                document.getElementById('class-start-time').value = editingClass.startTime;
                document.getElementById('class-end-time').value = editingClass.endTime;
                document.getElementById('class-color').value = editingClass.color;
                
                document.querySelector('button[type="submit"]').innerHTML = '<i class="fas fa-save me-2"></i> Actualizar Clase';
            }
        }

        function deleteClass(id) {
            if (confirm('¿Estás seguro de que quieres eliminar esta clase?')) {
                classes = classes.filter(c => c.id !== id);
                saveClasses();
                renderSchedule();
                renderClassList();
                mostrarAlerta('Clase eliminada exitosamente', 'success');
            }
        }

        // Event listeners para horarios
        document.getElementById('class-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const classData = {
                id: editingClass ? editingClass.id : Date.now(),
                name: formData.get('class-name') || document.getElementById('class-name').value,
                professor: formData.get('class-professor') || document.getElementById('class-professor').value,
                room: formData.get('class-room') || document.getElementById('class-room').value,
                day: formData.get('class-day') || document.getElementById('class-day').value,
                startTime: formData.get('class-start-time') || document.getElementById('class-start-time').value,
                endTime: formData.get('class-end-time') || document.getElementById('class-end-time').value,
                color: formData.get('class-color') || document.getElementById('class-color').value
            };

            // Validar conflictos de horario
            const conflict = classes.find(c => 
                c.id !== classData.id &&
                c.day === classData.day && 
                c.startTime === classData.startTime
            );

            if (conflict) {
                mostrarAlerta('Ya existe una clase en ese horario', 'danger');
                return;
            }

            if (editingClass) {
                const index = classes.findIndex(c => c.id === editingClass.id);
                classes[index] = classData;
                editingClass = null;
                document.querySelector('button[type="submit"]').innerHTML = '<i class="fas fa-plus me-2"></i> Agregar Clase';
            } else {
                classes.push(classData);
            }

            saveClasses();
            renderSchedule();
            renderClassList();
            this.reset();
            mostrarAlerta(editingClass ? 'Clase actualizada exitosamente' : 'Clase agregada exitosamente', 'success');
        });

        // Color picker para horarios
        document.querySelectorAll('.color-option').forEach(option => {
            option.addEventListener('click', function() {
                const color = this.dataset.color;
                document.getElementById('class-color').value = color;
                
                document.querySelectorAll('.color-option').forEach(opt => opt.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // ====== FUNCIONES PARA USUARIOS (EXISTENTES) ======
        async function cargarUsuarios() {
            try {
                const response = await fetch('api/usuarios.php');
                const data = await response.json();
                if (data.success) {
                    let html = `
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Correo</th>
                                        <th>Rol</th>
                                        <th>Fecha Registro</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;
                    data.data.forEach(usuario => {
                        html += `
                            <tr>
                                <td>${usuario.id}</td>
                                <td>${usuario.nombre}</td>
                                <td>${usuario.correo}</td>
                                <td><span class="badge ${usuario.rol === 'administrador' ? 'bg-danger' : 'bg-primary'}">${usuario.rol}</span></td>
                                <td>${new Date(usuario.fecha_registro).toLocaleDateString('es-ES')}</td>
                                <td><span class="badge bg-success">Activo</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary me-1" onclick="editarUsuario(${usuario.id})">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="eliminarUsuario(${usuario.id})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                    });
                    html += '</tbody></table></div>';
                    document.getElementById('tabla-usuarios-container').innerHTML = html;
                }
            } catch (error) {
                console.error('Error:', error);
                mostrarAlerta('Error al cargar usuarios', 'danger');
            }
        }

        function mostrarModalUsuario(id = null) {
            usuarioActual = id;
            const modal = new bootstrap.Modal(document.getElementById('modalUsuario'));
            if (id) {
                document.getElementById('modalUsuarioTitulo').textContent = 'Editar Usuario';
                cargarDatosUsuario(id);
            } else {
                document.getElementById('modalUsuarioTitulo').textContent = 'Nuevo Usuario';
                document.getElementById('formUsuario').reset();
                document.getElementById('usuario_password').required = true;
            }
            modal.show();
        }

        async function cargarDatosUsuario(id) {
            try {
                const response = await fetch(`api/usuarios.php?id=${id}`);
                const data = await response.json();
                if (data.success) {
                    document.getElementById('usuario_id').value = data.data.id;
                    document.getElementById('usuario_nombre').value = data.data.nombre;
                    document.getElementById('usuario_correo').value = data.data.correo;
                    document.getElementById('usuario_rol').value = data.data.rol;
                    document.getElementById('usuario_password').required = false;
                }
            } catch (error) {
                console.error('Error:', error);
                mostrarAlerta('Error al cargar datos del usuario', 'danger');
            }
        }

        function editarUsuario(id) {
            mostrarModalUsuario(id);
        }

        async function eliminarUsuario(id) {
            if (confirm('¿Está seguro de eliminar este usuario?')) {
                try {
                    const response = await fetch('api/usuarios.php', {
                        method: 'DELETE',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id: id })
                    });
                    const data = await response.json();
                    if (data.success) {
                        mostrarAlerta(data.message, 'success');
                        cargarUsuarios();
                    } else {
                        mostrarAlerta(data.message, 'danger');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    mostrarAlerta('Error al eliminar usuario', 'danger');
                }
            }
        }

        document.getElementById('formUsuario').addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            try {
                const method = usuarioActual ? 'PUT' : 'POST';
                const response = await fetch('api/usuarios.php', {
                    method: method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();
                if (result.success) {
                    mostrarAlerta(result.message, 'success');
                    bootstrap.Modal.getInstance(document.getElementById('modalUsuario')).hide();
                    cargarUsuarios();
                } else {
                    mostrarAlerta(result.message, 'danger');
                }
            } catch (error) {
                console.error('Error:', error);
                mostrarAlerta('Error al guardar usuario', 'danger');
            }
        });

        function mostrarAlerta(mensaje, tipo) {
            const alertaHtml = `
                <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
                    <i class="fas fa-${tipo === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
                    ${mensaje}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            const container = document.querySelector('.main-content');
            container.insertAdjacentHTML('afterbegin', alertaHtml);
            setTimeout(() => {
                const alerta = container.querySelector('.alert');
                if (alerta) {
                    alerta.remove();
                }
            }, 5000);
        }

        // Mostrar dashboard por defecto
        mostrarSeccion('dashboard');
    </script>
</body>
</html>