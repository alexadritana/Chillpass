<?php
// public/login.php
require_once '../classes/SessionManager.php';

// Si ya está logueado, redirigir según el rol
if (SessionManager::estaLogueado()) {
    if (SessionManager::esAdministrador()) {
        header('Location: ../admin/dashboard.php');
    } else {
        header('Location: ../views/index.html');
    }
    exit();
}

// Obtener mensaje si existe
$mensaje = SessionManager::obtenerMensaje();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - ChillPass</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --shadow-color: rgba(102, 126, 234, 0.4);
        }

        body {
            background: var(--primary-gradient);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-container {
            display: flex;
            min-height: 100vh;
        }

        .image-section {
            flex: 1;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .image-content {
            text-align: center;
            color: white;
        }

        .image-content h1 {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .image-content p {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 400px;
            margin: 0 auto;
        }

        .form-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 0;
            width: 100%;
            max-width: 450px;
            overflow: hidden;
        }

        .card-header {
            background: var(--primary-gradient);
            color: white;
            padding: 2rem;
            text-align: center;
            border: none;
        }

        .brand-logo {
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .brand-tagline {
            opacity: 0.9;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .card-header h2 {
            margin: 0;
            font-size: 1.5rem;
        }

        .card-body {
            padding: 2rem;
        }

        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 1rem 1rem 1rem 3rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem var(--shadow-color);
            background: white;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .form-label i {
            color: #667eea;
            margin-right: 0.5rem;
        }

        .btn-primary-custom {
            background: var(--primary-gradient);
            border: none;
            border-radius: 15px;
            padding: 1rem 2rem;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px var(--shadow-color);
        }

        .btn-primary-custom:active {
            transform: translateY(0);
        }

        .auth-text {
            margin-top: 1.5rem;
            color: #666;
        }

        .auth-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .auth-link:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .alert-custom {
            border: none;
            border-radius: 15px;
            padding: 1rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }

        .alert-danger-custom {
            background: linear-gradient(135deg, #ff6b6b, #ee5a5a);
            color: white;
        }

        .alert-success-custom {
            background: var(--success-gradient);
            color: white;
        }

        .alert-custom i {
            margin-right: 0.5rem;
            font-size: 1.2rem;
        }

        .logo-image {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin: 1rem auto;
            display: block;
            border: 3px solid rgba(255, 255, 255, 0.3);
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }
            
            .image-section {
                flex: none;
                min-height: 200px;
            }
            
            .image-content h1 {
                font-size: 2rem;
            }
            
            .image-content p {
                font-size: 1rem;
            }
        }

        .loading {
            opacity: 0.7;
            pointer-events: none;
        }

        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Sección de imagen -->
        <div class="image-section">
            <div class="image-content">
                <h1><i class="fas fa-graduation-cap"></i> ChillPass</h1>
                <p>Transforma tu experiencia de estudio con herramientas diseñadas para el éxito académico</p>
                <div class="mt-4">
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <div class="mt-2">
                        <small>Más de 1000 estudiantes confían en nosotros</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sección del formulario -->
        <div class="form-section">
            <div class="login-card">
                <div class="card-header">
                    <div class="brand-logo">
                        <i class="fas fa-graduation-cap"></i> ChillPass
                    </div>
                    <div class="brand-tagline">El enfoque que necesitas para aprobar</div>
                    <h2><i class="fas fa-sign-in-alt icon"></i>Iniciar Sesión</h2>
                </div>
                
                <div class="card-body">
                    <!-- Mostrar mensajes -->
                    <?php if ($mensaje): ?>
                        <div class="alert-custom <?php echo $mensaje['tipo'] === 'error' ? 'alert-danger-custom' : 'alert-success-custom'; ?>">
                            <i class="fas <?php echo $mensaje['tipo'] === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle'; ?>"></i>
                            <?php echo htmlspecialchars($mensaje['texto']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <img src="../img/chillpass.jpg" class="logo-image" alt="ChillPass" onerror="this.style.display='none'">

                    <form action="../php/procesar_login.php" method="POST" id="loginForm">
                        <div class="mb-3">
                            <label for="correo" class="form-label">
                                <i class="fas fa-envelope"></i> Correo electrónico
                            </label>
                            <input type="email" class="form-control" name="correo" id="correo" 
                                   placeholder="Ingrese su correo electrónico..." required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock"></i> Contraseña
                            </label>
                            <input type="password" class="form-control" name="password" id="password" 
                                   placeholder="Ingrese su contraseña..." required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary-custom w-100" id="loginBtn">
                            <span class="btn-text">
                                <i class="fas fa-sign-in-alt"></i> Ingresar
                            </span>
                            <span class="btn-loading d-none">
                                <span class="spinner-border spinner-border-sm me-2"></span>
                                Iniciando...
                            </span>
                        </button>
                        
                        <div class="text-center auth-text">
                            ¿No tienes cuenta? 
                            <a href="registro.php" class="auth-link">
                                <i class="fas fa-user-plus"></i> Regístrate aquí
                            </a>
                        </div>

                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <strong>Usuario de prueba:</strong><br>
                                Admin: admin@chillpass.com / admin123<br>
                                Usuario: usuario@test.com / 123456
                            </small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('loginForm').addEventListener('submit', function() {
            const btn = document.getElementById('loginBtn');
            const btnText = btn.querySelector('.btn-text');
            const btnLoading = btn.querySelector('.btn-loading');
            
            btn.disabled = true;
            btn.classList.add('loading');
            btnText.classList.add('d-none');
            btnLoading.classList.remove('d-none');
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert-custom');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);

        // Add floating animation to logo
        const logo = document.querySelector('.logo-image');
        if (logo) {
            setInterval(() => {
                logo.style.transform = 'translateY(-5px)';
                setTimeout(() => {
                    logo.style.transform = 'translateY(0)';
                }, 1000);
            }, 2000);
        }
    </script>
</body>
</html>