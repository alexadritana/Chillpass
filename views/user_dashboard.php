<?php
// views/user_dashboard.php
require_once '../classes/SessionManager.php';
require_once '../config/Database.php';

// Verificar que esté logueado
SessionManager::redirigirSiNoLogueado();

// Obtener información del usuario
$usuario = SessionManager::obtenerInfoUsuario();
$mensaje = SessionManager::obtenerMensaje();

// Si es administrador, redirigir al panel admin
if (SessionManager::esAdministrador()) {
    header('Location: ../admin/dashboard.php');
    exit();
}

// Obtener datos del usuario actual
$conn = Database::obtenerConexion();
$usuario_id = $usuario['id'];

// Consultar horario del día actual
$dia_actual = date('N'); // 1=lunes, 7=domingo
$dias_semana = ['', 'lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo'];
$dia_nombre = $dias_semana[$dia_actual];

$stmt = $conn->prepare("
    SELECT * FROM horarios 
    WHERE usuario_id = ? AND dia_semana = ? AND activo = 1 
    ORDER BY hora_inicio
");
$stmt->execute([$usuario_id, $dia_nombre]);
$horario_hoy = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Consultar próximos recordatorios (próximos 7 días)
$stmt = $conn->prepare("
    SELECT * FROM recordatorios 
    WHERE usuario_id = ? AND fecha_recordatorio >= NOW() 
    AND fecha_recordatorio <= DATE_ADD(NOW(), INTERVAL 7 DAY)
    AND completado = 0
    ORDER BY fecha_recordatorio ASC 
    LIMIT 5
");
$stmt->execute([$usuario_id]);
$proximos_recordatorios = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Consultar notas recientes
$stmt = $conn->prepare("
    SELECT * FROM notas 
    WHERE usuario_id = ? 
    ORDER BY fecha_actualizacion DESC 
    LIMIT 4
");
$stmt->execute([$usuario_id]);
$notas_recientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Estadísticas del usuario
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM horarios WHERE usuario_id = ? AND activo = 1");
$stmt->execute([$usuario_id]);
$total_materias = $stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM notas WHERE usuario_id = ?");
$stmt->execute([$usuario_id]);
$total_notas = $stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM recordatorios WHERE usuario_id = ? AND completado = 0");
$stmt->execute([$usuario_id]);
$recordatorios_pendientes = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Dashboard - ChillPass</title>
    
    <!-- CDN de Bootstrap y FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --warning-gradient: linear-gradient(135deg, #ffeaa7 0%, #fab1a0 100%);
            --info-gradient: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
            --shadow-color: rgba(102, 126, 234, 0.15);
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        /* === SIDEBAR === */
        .sidebar {
            background: var(--primary-gradient);
            min-height: 100vh;
            width: 280px;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar.collapsed {
            width: 70px;
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar.collapsed .sidebar-header {
            padding: 1rem 0.5rem;
        }

        .brand-logo {
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .brand-tagline {
            color: rgba(255,255,255,0.8);
            font-size: 0.85rem;
        }

        .sidebar.collapsed .brand-tagline {
            display: none;
        }

        .sidebar-menu {
            padding: 1rem 0;
        }

        .menu-item {
            display: block;
            padding: 1rem 1.5rem;
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
        }

        .sidebar.collapsed .menu-item {
            padding: 1rem 0.8rem;
            text-align: center;
        }

        .menu-item:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(5px);
        }

        .menu-item.active {
            background: rgba(255,255,255,0.2);
            color: white;
            border-right: 4px solid white;
        }

        .menu-item i {
            width: 20px;
            margin-right: 10px;
            font-size: 1.1rem;
        }

        .sidebar.collapsed .menu-item span {
            display: none;
        }

        /* === MAIN CONTENT === */
        .main-content {
            margin-left: 280px;
            transition: all 0.3s ease;
            min-height: 100vh;
        }

        .main-content.expanded {
            margin-left: 70px;
        }

        .top-navbar {
            background: white;
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px var(--shadow-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-left h1 {
            margin: 0;
            color: #333;
            font-size: 1.8rem;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .welcome-section {
            padding: 2rem;
            background: white;
            margin: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px var(--shadow-color);
        }

        .welcome-title {
            color: #333;
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* === DASHBOARD CARDS === */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            padding: 2rem;
        }

        .dashboard-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px var(--shadow-color);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .dashboard-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
        }

        .dashboard-card.primary::before { background: var(--primary-gradient); }
        .dashboard-card.success::before { background: var(--success-gradient); }
        .dashboard-card.warning::before { background: var(--warning-gradient); }
        .dashboard-card.info::before { background: var(--info-gradient); }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px var(--shadow-color);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }

        .card-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #333;
            margin: 0;
        }

        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }

        .card-icon.primary { background: var(--primary-gradient); }
        .card-icon.success { background: var(--success-gradient); }
        .card-icon.warning { background: var(--warning-gradient); color: #333; }
        .card-icon.info { background: var(--info-gradient); }

        .card-content {
            color: #666;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        /* === STATS GRID === */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            padding: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 3px 10px var(--shadow-color);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }

        /* === HORARIOS Y LISTAS === */
        .horario-item, .nota-item, .recordatorio-item {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 0.8rem;
            border-left: 4px solid #667eea;
            transition: all 0.3s ease;
        }

        .horario-item:hover, .nota-item:hover, .recordatorio-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }

        .horario-tiempo {
            font-weight: bold;
            color: #667eea;
            font-size: 0.9rem;
        }

        .horario-materia {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
        }

        .horario-profesor {
            color: #666;
            font-size: 0.9rem;
        }

        /* === BOTONES === */
        .btn-toggle {
            background: none;
            border: none;
            color: #333;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-toggle:hover {
            background: #f8f9fa;
        }

        .btn-logout {
            background: var(--secondary-gradient);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(240, 147, 251, 0.4);
        }

        /* === RESPONSIVE === */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .dashboard-cards, .stats-grid {
                grid-template-columns: 1fr;
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="brand-logo">
                <i class="fas fa-graduation-cap"></i> ChillPass
            </div>
            <div class="brand-tagline">Panel de Estudiante</div>
        </div>
        
        <nav class="sidebar-menu">
            <a href="#" class="menu-item active">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="../views/horarios.php" class="menu-item">
                <i class="fas fa-calendar-alt"></i>
                <span>Mi Horario</span>
            </a>
            <a href="../views/notas.php" class="menu-item">
                <i class="fas fa-sticky-note"></i>
                <span>Mis Notas</span>
            </a>
            <a href="../views/recordatorios.php" class="menu-item">
                <i class="fas fa-bell"></i>
                <span>Recordatorios</span>
            </a>
            <a href="../views/perfil.php" class="menu-item">
                <i class="fas fa-user"></i>
                <span>Mi Perfil</span>
            </a>
            <hr style="border-color: rgba(255,255,255,0.2); margin: 1rem 1.5rem;">
            <a href="../php/logout.php" class="menu-item">
                <i class="fas fa-sign-out-alt"></i>
                <span>Cerrar Sesión</span>
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="navbar-left">
                <button class="btn-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <h1>Mi Dashboard</h1>
            </div>
            <div class="navbar-right">
                <div class="user-info">
                    <div class="user-avatar">
                        <?= strtoupper(substr($usuario['nombre'], 0, 1)) ?>
                    </div>
                    <span>Hola, <?= htmlspecialchars($usuario['nombre']) ?></span>
                </div>
                <button class="btn-logout" onclick="location.href='../php/logout.php'">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Salir</span>
                </button>
            </div>
        </div>

        <!-- Welcome Section -->
        <div class="welcome-section">
            <h2 class="welcome-title">¡Bienvenido de vuelta, <?= htmlspecialchars($usuario['nombre']) ?>!</h2>
            <p class="welcome-subtitle">
                <i class="fas fa-calendar"></i>
                Hoy es <?= strftime('%A, %d de %B de %Y') ?>
            </p>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= $total_materias ?></div>
                <div class="stat-label">Materias</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $total_notas ?></div>
                <div class="stat-label">Notas</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $recordatorios_pendientes ?></div>
                <div class="stat-label">Pendientes</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= count($horario_hoy) ?></div>
                <div class="stat-label">Clases Hoy</div>
            </div>
        </div>

        <!-- Dashboard Cards -->
        <div class="dashboard-cards">
            <!-- Horario del Día -->
            <div class="dashboard-card primary">
                <div class="card-header">
                    <h3 class="card-title">Clases de Hoy</h3>
                    <div class="card-icon primary">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <div class="card-content">
                    <?php if (empty($horario_hoy)): ?>
                        <p class="text-muted">No tienes clases programadas para hoy 🎉</p>
                    <?php else: ?>
                        <?php foreach ($horario_hoy as $clase): ?>
                            <div class="horario-item">
                                <div class="horario-tiempo">
                                    <?= date('H:i', strtotime($clase['hora_inicio'])) ?> - 
                                    <?= date('H:i', strtotime($clase['hora_fin'])) ?>
                                </div>
                                <div class="horario-materia"><?= htmlspecialchars($clase['materia']) ?></div>
                                <?php if ($clase['profesor']): ?>
                                    <div class="horario-profesor"><?= htmlspecialchars($clase['profesor']) ?> - <?= htmlspecialchars($clase['aula']) ?></div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Próximos Recordatorios -->
            <div class="dashboard-card warning">
                <div class="card-header">
                    <h3 class="card-title">Próximos Recordatorios</h3>
                    <div class="card-icon warning">
                        <i class="fas fa-bell"></i>
                    </div>
                </div>
                <div class="card-content">
                    <?php if (empty($proximos_recordatorios)): ?>
                        <p class="text-muted">No tienes recordatorios pendientes 📅</p>
                    <?php else: ?>
                        <?php foreach ($proximos_recordatorios as $recordatorio): ?>
                            <div class="recordatorio-item">
                                <div style="font-weight: bold; color: #f39c12;">
                                    <?= htmlspecialchars($recordatorio['titulo']) ?>
                                </div>
                                <div style="font-size: 0.9rem; color: #666;">
                                    <?= date('d/m/Y H:i', strtotime($recordatorio['fecha_recordatorio'])) ?>
                                </div>
                                <?php if ($recordatorio['descripcion']): ?>
                                    <div style="font-size: 0.85rem; color: #888; margin-top: 0.3rem;">
                                        <?= htmlspecialchars(substr($recordatorio['descripcion'], 0, 80)) ?>...
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Notas Recientes -->
            <div class="dashboard-card success">
                <div class="card-header">
                    <h3 class="card-title">Notas Recientes</h3>
                    <div class="card-icon success">
                        <i class="fas fa-sticky-note"></i>
                    </div>
                </div>
                <div class="card-content">
                    <?php if (empty($notas_recientes)): ?>
                        <p class="text-muted">No tienes notas guardadas aún 📝</p>
                        <a href="../views/notas.php" class="btn btn-sm btn-outline-success">Crear primera nota</a>
                    <?php else: ?>
                        <?php foreach ($notas_recientes as $nota): ?>
                            <div class="nota-item">
                                <div style="font-weight: bold; color: #27ae60;">
                                    <?= htmlspecialchars($nota['titulo']) ?>
                                </div>
                                <div style="font-size: 0.85rem; color: #666; margin-top: 0.3rem;">
                                    <?= htmlspecialchars(substr($nota['contenido'], 0, 100)) ?>...
                                </div>
                                <div style="font-size: 0.8rem; color: #888; margin-top: 0.3rem;">
                                    <?= date('d/m/Y H:i', strtotime($nota['fecha_actualizacion'])) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Acciones Rápidas -->
            <div class="dashboard-card info">
                <div class="card-header">
                    <h3 class="card-title">Acciones Rápidas</h3>
                    <div class="card-icon info">
                        <i class="fas fa-rocket"></i>
                    </div>
                </div>
                <div class="card-content">
                    <div class="d-grid gap-2">
                        <a href="../views/horarios.php" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Agregar Clase
                        </a>
                        <a href="../views/notas.php" class="btn btn-success">
                            <i class="fas fa-edit"></i> Nueva Nota
                        </a>
                        <a href="../views/recordatorios.php" class="btn btn-warning">
                            <i class="fas fa-bell-plus"></i> Crear Recordatorio
                        </a>
                        <a href="../views/perfil.php" class="btn btn-info">
                            <i class="fas fa-user-edit"></i> Editar Perfil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Configurar idioma español para fechas
        if (typeof window !== 'undefined') {
            // Configuración local para español
            document.addEventListener('DOMContentLoaded', function() {
                console.log('Dashboard de usuario cargado correctamente');
            });
        }

        // Toggle Sidebar
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        }

        // Auto-hide sidebar en móviles
        if (window.innerWidth <= 768) {
            document.getElementById('sidebar').classList.add('collapsed');
            document.getElementById('mainContent').classList.add('expanded');
        }

        // Responsive sidebar
        window.addEventListener('resize', function() {
            if (window.innerWidth <= 768) {
                document.getElementById('sidebar').classList.add('collapsed');
                document.getElementById('mainContent').classList.add('expanded');
            }
        });

        // Animaciones suaves para las cards
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observar todas las cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.dashboard-card, .stat-card');
            cards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.6s ease-out';
                observer.observe(card);
            });
        });

        // Función para mostrar notificaciones
        function mostrarNotificacion(mensaje, tipo = 'info') {
            // Crear elemento de notificación
            const notification = document.createElement('div');
            notification.className = `alert alert-${tipo} alert-dismissible fade show position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            notification.innerHTML = `
                ${mensaje}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            document.body.appendChild(notification);
            
            // Auto-ocultar después de 5 segundos
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 5000);
        }

        // Verificar si hay mensajes de sesión
        <?php if ($mensaje): ?>
            mostrarNotificacion('<?= addslashes($mensaje['texto']) ?>', '<?= $mensaje['tipo'] === 'exito' ? 'success' : ($mensaje['tipo'] === 'error' ? 'danger' : $mensaje['tipo']) ?>');
        <?php endif; ?>

        // Función para actualizar la hora actual
        function actualizarHora() {
            const ahora = new Date();
            const horaActual = ahora.getHours().toString().padStart(2, '0') + ':' + 
                             ahora.getMinutes().toString().padStart(2, '0');
            
            // Resaltar clase actual
            const horariosHoy = document.querySelectorAll('.horario-item');
            horariosHoy.forEach(horario => {
                const tiempoElement = horario.querySelector('.horario-tiempo');
                if (tiempoElement) {
                    const tiempos = tiempoElement.textContent.split(' - ');
                    const inicio = tiempos[0];
                    const fin = tiempos[1];
                    
                    if (horaActual >= inicio && horaActual <= fin) {
                        horario.style.backgroundColor = '#e3f2fd';
                        horario.style.borderLeftColor = '#2196f3';
                        horario.style.borderLeftWidth = '6px';
                    }
                }
            });
        }

        // Actualizar cada minuto
        setInterval(actualizarHora, 60000);
        actualizarHora(); // Ejecutar inmediatamente

        // Función para cargar contenido dinámico (próximas características)
        async function cargarDatosDinamicos() {
            // Aquí se pueden cargar datos adicionales vía AJAX
            // Por ejemplo: clima, noticias del colegio, etc.
        }

        // Efectos de hover mejorados
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.dashboard-card');
            
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });
        });
    </script>
</body>
</html>