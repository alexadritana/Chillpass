<?php
require_once '../classes/SessionManager.php';
SessionManager::iniciarSesion();
$mensaje = SessionManager::obtenerMensaje();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            padding: 50px 40px;
            max-width: 450px;
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        .register-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #f5576c);
            background-size: 400% 400%;
            animation: gradientShift 3s ease infinite;
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .register-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .register-header .icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        .register-header .icon i {
            font-size: 35px;
            color: white;
        }

        .register-header h2 {
            color: #2c3e50;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .register-header p {
            color: #7f8c8d;
            font-size: 14px;
        }

        .mensaje {
            margin-bottom: 25px;
            padding: 15px 20px;
            border-radius: 12px;
            text-align: center;
            font-weight: 500;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from { transform: translateY(-10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .mensaje.error {
            background: linear-gradient(135deg, #ff6b6b, #ee5a5a);
            color: white;
            box-shadow: 0 5px 15px rgba(238, 90, 90, 0.3);
        }

        .mensaje.success {
            background: linear-gradient(135deg, #51cf66, #40c057);
            color: white;
            box-shadow: 0 5px 15px rgba(64, 192, 87, 0.3);
        }

        .form-group {
            position: relative;
            margin-bottom: 25px;
        }

        .form-group i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #95a5a6;
            font-size: 16px;
            z-index: 2;
        }

        .form-group input {
            width: 100%;
            padding: 18px 18px 18px 55px;
            border: 2px solid #e1e5e9;
            border-radius: 12px;
            font-size: 15px;
            background: #f8f9fa;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-group input:focus {
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-group input:focus + .form-label,
        .form-group input:not(:placeholder-shown) + .form-label {
            transform: translateY(-28px) scale(0.8);
            color: #667eea;
        }

        .submit-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 25px;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .login-link-container {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #e1e5e9;
        }

        .login-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .login-link:hover {
            color: #764ba2;
            transform: translateX(-3px);
        }

        .loading {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid transparent;
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .password-match {
            font-size: 12px;
            margin-top: 5px;
            margin-bottom: -10px;
            padding-left: 15px;
            transition: all 0.3s ease;
        }

        .password-match.match {
            color: #27ae60;
        }

        .password-match.no-match {
            color: #e74c3c;
        }

        .password-strength {
            font-size: 12px;
            margin-top: 5px;
            margin-bottom: -10px;
            padding-left: 15px;
            transition: all 0.3s ease;
        }

        .password-strength.weak {
            color: #e74c3c;
        }

        .password-strength.medium {
            color: #f39c12;
        }

        .password-strength.strong {
            color: #27ae60;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .register-container {
                padding: 30px 25px;
                margin: 10px;
            }
            
            .register-header h2 {
                font-size: 24px;
            }
            
            .form-group input {
                padding: 15px 15px 15px 50px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <div class="icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <h2>Crear Cuenta</h2>
            <p>Únete a nuestra comunidad</p>
        </div>

        <?php if ($mensaje): ?>
            <div class="mensaje <?= $mensaje['tipo'] ?>">
                <i class="fas <?= $mensaje['tipo'] === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i>
                <?= htmlspecialchars($mensaje['texto']) ?>
            </div>
        <?php endif; ?>

        <form action="../php/procesar_registro.php" method="POST" autocomplete="off" id="registerForm">
            <div class="form-group">
                <i class="fas fa-user"></i>
                <input type="text" name="nombre" placeholder="Nombre completo" required>
            </div>

            <div class="form-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="correo" placeholder="Correo electrónico" required>
            </div>

            <div class="form-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Contraseña" required minlength="6">
            </div>

            <div class="form-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="confirmar_password" id="confirmar_password" placeholder="Confirmar contraseña" required>
            </div>

            <input type="hidden" name="rol" value="usuario">
            
            <button type="submit" class="submit-btn">
                <span class="btn-text">Registrarse</span>
                <div class="loading"></div>
            </button>
        </form>

        <div class="login-link-container">
            <a class="login-link" href="login.php">
                <i class="fas fa-arrow-left"></i>
                ¿Ya tienes cuenta? Inicia sesión
            </a>
        </div>
    </div>

    <script>
        // Validación de contraseñas
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirmar_password');
        let passwordStrengthDiv;
        let passwordMatchDiv;

        // Crear elementos de validación
        function createValidationElements() {
            // Elemento para mostrar fortaleza de contraseña
            passwordStrengthDiv = document.createElement('div');
            passwordStrengthDiv.className = 'password-strength';
            passwordInput.parentElement.appendChild(passwordStrengthDiv);

            // Elemento para mostrar si las contraseñas coinciden
            passwordMatchDiv = document.createElement('div');
            passwordMatchDiv.className = 'password-match';
            confirmPasswordInput.parentElement.appendChild(passwordMatchDiv);
        }

        // Función para evaluar la fortaleza de la contraseña
        function evaluatePasswordStrength(password) {
            let strength = 0;
            let message = '';

            if (password.length >= 8) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/\d/.test(password)) strength++;
            if (/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)) strength++;

            if (password.length === 0) {
                message = '';
                passwordStrengthDiv.className = 'password-strength';
            } else if (strength <= 2) {
                message = '🔴 Contraseña débil';
                passwordStrengthDiv.className = 'password-strength weak';
            } else if (strength <= 4) {
                message = '🟡 Contraseña media';
                passwordStrengthDiv.className = 'password-strength medium';
            } else {
                message = '🟢 Contraseña fuerte';
                passwordStrengthDiv.className = 'password-strength strong';
            }

            passwordStrengthDiv.textContent = message;
        }

        // Función para verificar si las contraseñas coinciden
        function checkPasswordMatch() {
            const password = passwordInput.value;
            const confirmPassword = confirmPasswordInput.value;

            if (confirmPassword === '') {
                passwordMatchDiv.textContent = '';
                passwordMatchDiv.className = 'password-match';
            } else if (password === confirmPassword) {
                passwordMatchDiv.textContent = '✅ Las contraseñas coinciden';
                passwordMatchDiv.className = 'password-match match';
            } else {
                passwordMatchDiv.textContent = '❌ Las contraseñas no coinciden';
                passwordMatchDiv.className = 'password-match no-match';
            }
        }

        // Inicializar validación cuando el DOM esté listo
        document.addEventListener('DOMContentLoaded', function() {
            createValidationElements();
        });

        // Event listeners para validación en tiempo real
        passwordInput.addEventListener('input', function() {
            evaluatePasswordStrength(this.value);
            checkPasswordMatch();
        });

        confirmPasswordInput.addEventListener('input', checkPasswordMatch);

        // Validación del formulario antes del envío
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = passwordInput.value;
            const confirmPassword = confirmPasswordInput.value;

            // Verificar que las contraseñas coincidan
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Las contraseñas no coinciden. Por favor, verifícalas.');
                return false;
            }

            // Verificar longitud mínima
            if (password.length < 6) {
                e.preventDefault();
                alert('La contraseña debe tener al menos 6 caracteres.');
                return false;
            }

            // Si todo está bien, mostrar loading
            const submitBtn = document.querySelector('.submit-btn');
            const btnText = document.querySelector('.btn-text');
            const loading = document.querySelector('.loading');
            
            submitBtn.disabled = true;
            btnText.style.display = 'none';
            loading.style.display = 'block';
        });

        // Agregar efectos de focus suaves
        document.querySelectorAll('.form-group input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });
    </script>
</body>
</html>