<?php
session_start();

// Función para limpiar completamente la sesión
function destruirSesionCompleta() {
    // Eliminar todas las variables de sesión
    $_SESSION = array();
    
    // Si se desea destruir la sesión completamente, eliminar también la cookie de sesión
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Finalmente, destruir la sesión
    session_destroy();
    
    return true;
}

$mensaje = "";
$tipo = "info";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
    if (destruirSesionCompleta()) {
        $mensaje = "✅ Sesión destruida exitosamente. Todas las cookies y datos de sesión han sido eliminados.";
        $tipo = "success";
    } else {
        $mensaje = "❌ Error al destruir la sesión.";
        $tipo = "error";
    }
} else {
    $mensaje = "⚠️ ¿Estás seguro de que quieres destruir la sesión actual?";
    $tipo = "warning";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destruir Sesión</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); text-align: center; }
        .mensaje { padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .mensaje.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .mensaje.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .mensaje.warning { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
        .mensaje.info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .btn { display: inline-block; padding: 12px 20px; margin: 5px; text-decoration: none; border-radius: 5px; font-weight: bold; cursor: pointer; border: none; font-size: 14px; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-primary { background: #007cba; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn:hover { opacity: 0.8; }
        form { display: inline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🗑️ Destruir Sesión</h1>
        
        <div class="mensaje <?php echo $tipo; ?>">
            <?php echo $mensaje; ?>
        </div>

        <?php if (!isset($_POST['confirmar'])): ?>
            <!-- Formulario de confirmación -->
            <form method="POST">
                <input type="hidden" name="confirmar" value="1">
                <button type="submit" class="btn btn-danger">🗑️ Sí, Destruir Sesión</button>
            </form>
            <a href="debug_sesion.php" class="btn btn-secondary">❌ Cancelar</a>
        <?php else: ?>
            <!-- Después de destruir la sesión -->
            <div style="margin-top: 20px;">
                <a href="../public/login.php" class="btn btn-primary">🔐 Ir al Login</a>
                <a href="debug_sesion.php" class="btn btn-secondary">🔍 Ver Debug de Sesión</a>
            </div>
        <?php endif; ?>
        
        <hr style="margin: 30px 0;">
        <small>
            <strong>Nota:</strong> Esta acción eliminará toda la información de sesión y cookies relacionadas con tu aplicación.
        </small>
    </div>
</body>
</html>