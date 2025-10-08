<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug de Sesión</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .info-section { margin-bottom: 20px; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        .info-section h3 { margin-top: 0; color: #333; }
        pre { background: #f8f8f8; padding: 10px; border-radius: 3px; overflow-x: auto; }
        .btn { display: inline-block; padding: 10px 15px; background: #007cba; color: white; text-decoration: none; border-radius: 3px; margin: 5px; }
        .btn-danger { background: #dc3545; }
        .btn:hover { opacity: 0.8; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 DEBUG DE SESIÓN</h1>
        
        <div class="info-section">
            <h3>📊 Información de Sesión</h3>
            <p><strong>Session ID:</strong> <?php echo session_id(); ?></p>
            <p><strong>Estado de sesión:</strong> <?php echo session_status() == PHP_SESSION_ACTIVE ? 'Activa' : 'Inactiva'; ?></p>
            <p><strong>Nombre de sesión:</strong> <?php echo session_name(); ?></p>
        </div>

        <div class="info-section">
            <h3>🗃️ Datos de Sesión ($_SESSION)</h3>
            <?php if (!empty($_SESSION)): ?>
                <pre><?php print_r($_SESSION); ?></pre>
            <?php else: ?>
                <p><em>No hay datos de sesión almacenados.</em></p>
            <?php endif; ?>
        </div>

        <div class="info-section">
            <h3>🍪 Cookies ($_COOKIE)</h3>
            <?php if (!empty($_COOKIE)): ?>
                <pre><?php print_r($_COOKIE); ?></pre>
            <?php else: ?>
                <p><em>No hay cookies establecidas.</em></p>
            <?php endif; ?>
        </div>

        <div class="info-section">
            <h3>🌐 Variables del Servidor</h3>
            <p><strong>HTTP_REFERER:</strong> <?php echo isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'No disponible'; ?></p>
            <p><strong>REQUEST_URI:</strong> <?php echo $_SERVER['REQUEST_URI']; ?></p>
            <p><strong>HTTP_HOST:</strong> <?php echo $_SERVER['HTTP_HOST']; ?></p>
        </div>

        <div class="info-section">
            <h3>⚡ Acciones</h3>
            <a href="destruir_sesion.php" class="btn btn-danger">🗑️ Destruir Sesión</a>
            <a href="../public/login.php" class="btn">🔐 Ir al Login</a>
            <a href="javascript:location.reload();" class="btn">🔄 Recargar Debug</a>
        </div>
    </div>
</body>
</html>