<?php
// classes/SessionManager.php - Versión mejorada
class SessionManager {
    
    // Tiempo límite de sesión (30 minutos)
    const TIEMPO_LIMITE = 1800; // 30 minutos en segundos
    
    public static function iniciarSesion() {
        if (session_status() === PHP_SESSION_NONE) {
            // Configuraciones de seguridad para la sesión
            ini_set('session.cookie_httponly', 1);
            ini_set('session.cookie_secure', 0); // Cambiar a 1 en HTTPS
            ini_set('session.use_only_cookies', 1);
            ini_set('session.gc_maxlifetime', self::TIEMPO_LIMITE);
            
            session_start();
        }
    }

    public static function login($usuario) {
        self::iniciarSesion();
        $_SESSION['usuario_id'] = $usuario->id;
        $_SESSION['usuario_nombre'] = $usuario->nombre;
        $_SESSION['usuario_correo'] = $usuario->correo;
        $_SESSION['usuario_rol'] = $usuario->rol;
        $_SESSION['login_time'] = time();
        $_SESSION['last_activity'] = time();
        
        // Regenerar ID de sesión por seguridad
        session_regenerate_id(true);
        
        // Log del login (opcional para debug)
        error_log("Login exitoso: " . $usuario->correo . " - Rol: " . $usuario->rol);
    }

    public static function logout() {
        self::iniciarSesion();
        
        // Log del logout (opcional)
        if (isset($_SESSION['usuario_correo'])) {
            error_log("Logout: " . $_SESSION['usuario_correo']);
        }
        
        // Limpiar todas las variables de sesión
        $_SESSION = array();
        
        // Si se desea destruir la sesión completamente, también se debe borrar la cookie de sesión
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Finalmente, destruir la sesión
        session_destroy();
    }

    public static function estaLogueado() {
        self::iniciarSesion();
        
        // Verificar si existe el usuario_id
        if (!isset($_SESSION['usuario_id']) || empty($_SESSION['usuario_id'])) {
            return false;
        }
        
        // Verificar timeout de sesión
        if (!self::verificarTiempoSesion()) {
            return false;
        }
        
        return true;
    }

    public static function esAdministrador() {
        self::iniciarSesion();
        $esAdmin = self::estaLogueado() && 
                   isset($_SESSION['usuario_rol']) && 
                   $_SESSION['usuario_rol'] === 'administrador';
        
        // Debug log
        error_log("Verificando admin - Logueado: " . (self::estaLogueado() ? 'Si' : 'No') . 
                 " - Rol: " . ($_SESSION['usuario_rol'] ?? 'No definido') . 
                 " - Es Admin: " . ($esAdmin ? 'Si' : 'No'));
        
        return $esAdmin;
    }

    public static function esUsuario() {
        self::iniciarSesion();
        return self::estaLogueado() && 
               isset($_SESSION['usuario_rol']) && 
               $_SESSION['usuario_rol'] === 'usuario';
    }

    public static function obtenerUsuarioId() {
        self::iniciarSesion();
        return $_SESSION['usuario_id'] ?? null;
    }

    public static function obtenerUsuarioNombre() {
        self::iniciarSesion();
        return $_SESSION['usuario_nombre'] ?? null;
    }

    public static function obtenerUsuarioRol() {
        self::iniciarSesion();
        return $_SESSION['usuario_rol'] ?? null;
    }

    public static function obtenerUsuarioCorreo() {
        self::iniciarSesion();
        return $_SESSION['usuario_correo'] ?? null;
    }

    public static function redirigirSiNoLogueado($ruta = '../public/login.php') {
        if (!self::estaLogueado()) {
            self::mostrarMensaje('error', 'Debe iniciar sesión para acceder a esta página');
            header("Location: " . $ruta);
            exit();
        }
    }

    public static function redirigirSiNoEsAdmin($ruta = '../public/login.php') {
        if (!self::esAdministrador()) {
            self::mostrarMensaje('error', 'Acceso denegado. Se requieren permisos de administrador');
            header("Location: " . $ruta);
            exit();
        }
    }

    public static function verificarTiempoSesion($tiempo_limite = null) {
        self::iniciarSesion();
        
        if ($tiempo_limite === null) {
            $tiempo_limite = self::TIEMPO_LIMITE;
        }
        
        if (isset($_SESSION['last_activity'])) {
            $tiempo_inactivo = time() - $_SESSION['last_activity'];
            
            if ($tiempo_inactivo > $tiempo_limite) {
                self::mostrarMensaje('warning', 'Su sesión ha expirado por inactividad');
                self::logout();
                return false;
            }
            
            // Actualizar tiempo de última actividad
            $_SESSION['last_activity'] = time();
        } else if (isset($_SESSION['login_time'])) {
            // Fallback al tiempo de login si no existe last_activity
            $_SESSION['last_activity'] = $_SESSION['login_time'];
        }
        
        return true;
    }

    public static function extenderSesion() {
        self::iniciarSesion();
        if (self::estaLogueado()) {
            $_SESSION['last_activity'] = time();
            return true;
        }
        return false;
    }

    public static function mostrarMensaje($tipo, $mensaje) {
        self::iniciarSesion();
        $_SESSION['mensaje_tipo'] = $tipo; // success, error, warning, info
        $_SESSION['mensaje_texto'] = $mensaje;
    }

    public static function obtenerMensaje() {
        self::iniciarSesion();
        
        if (isset($_SESSION['mensaje_tipo']) && isset($_SESSION['mensaje_texto'])) {
            $mensaje = [
                'tipo' => $_SESSION['mensaje_tipo'],
                'texto' => $_SESSION['mensaje_texto']
            ];
            
            // Limpiar mensaje después de mostrarlo
            unset($_SESSION['mensaje_tipo'], $_SESSION['mensaje_texto']);
            
            return $mensaje;
        }
        
        return null;
    }

    // Nuevo método para obtener información completa del usuario
    public static function obtenerInfoUsuario() {
        self::iniciarSesion();
        
        if (!self::estaLogueado()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['usuario_id'],
            'nombre' => $_SESSION['usuario_nombre'],
            'correo' => $_SESSION['usuario_correo'],
            'rol' => $_SESSION['usuario_rol'],
            'login_time' => $_SESSION['login_time'] ?? null,
            'last_activity' => $_SESSION['last_activity'] ?? null,
            'tiempo_sesion' => isset($_SESSION['login_time']) ? time() - $_SESSION['login_time'] : 0,
            'tiempo_inactivo' => isset($_SESSION['last_activity']) ? time() - $_SESSION['last_activity'] : 0
        ];
    }

    // Debug: Obtener toda la información de la sesión
    public static function debug() {
        self::iniciarSesion();
        return [
            'session_id' => session_id(),
            'session_status' => session_status(),
            'esta_logueado' => self::estaLogueado(),
            'es_admin' => self::esAdministrador(),
            'es_usuario' => self::esUsuario(),
            'datos_sesion' => $_SESSION,
            'info_usuario' => self::obtenerInfoUsuario()
        ];
    }
}
?>