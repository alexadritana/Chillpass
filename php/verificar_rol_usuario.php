<?php
// verificar_rol_usuario.php - Coloca en carpeta php/
require_once '../config/Database.php';

try {
    $conn = Database::obtenerConexion();
    
    echo "<h2>🔍 Verificación de Usuarios y Roles</h2>";
    
    // Consultar todos los usuarios
    $query = "SELECT id, nombre, correo, rol FROM usuarios ORDER BY id";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #f0f0f0;'>";
        echo "<th>ID</th><th>Nombre</th><th>Correo</th><th>Rol Actual</th><th>Acciones</th>";
        echo "</tr>";
        
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nombre']) . "</td>";
            echo "<td>" . htmlspecialchars($row['correo']) . "</td>";
            echo "<td><strong>" . htmlspecialchars($row['rol']) . "</strong></td>";
            echo "<td>";
            
            // Botones para cambiar rol
            if ($row['rol'] !== 'administrador') {
                echo "<a href='?cambiar_rol=administrador&id=" . $row['id'] . "' 
                        style='background: #28a745; color: white; padding: 5px 10px; 
                               text-decoration: none; border-radius: 3px; margin: 2px;'>
                        Hacer Admin</a>";
            }
            
            if ($row['rol'] !== 'usuario') {
                echo "<a href='?cambiar_rol=usuario&id=" . $row['id'] . "' 
                        style='background: #007bff; color: white; padding: 5px 10px; 
                               text-decoration: none; border-radius: 3px; margin: 2px;'>
                        Hacer Usuario</a>";
            }
            
            echo "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Procesar cambio de rol
    if (isset($_GET['cambiar_rol']) && isset($_GET['id'])) {
        $nuevo_rol = $_GET['cambiar_rol'];
        $usuario_id = (int)$_GET['id'];
        
        if (in_array($nuevo_rol, ['usuario', 'administrador'])) {
            $update_query = "UPDATE usuarios SET rol = ? WHERE id = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("si", $nuevo_rol, $usuario_id);
            
            if ($stmt->execute()) {
                echo "<div style='background: #d4edda; color: #155724; padding: 10px; 
                            border: 1px solid #c3e6cb; border-radius: 5px; margin: 10px 0;'>
                        ✅ Rol actualizado exitosamente a: <strong>$nuevo_rol</strong>
                      </div>";
                echo "<script>setTimeout(() => location.reload(), 1000);</script>";
            } else {
                echo "<div style='background: #f8d7da; color: #721c24; padding: 10px; 
                            border: 1px solid #f5c6cb; border-radius: 5px; margin: 10px 0;'>
                        ❌ Error al actualizar el rol
                      </div>";
            }
        }
    }
    
    echo "<hr>";
    echo "<h3>📝 Crear Usuario de Prueba Admin</h3>";
    
    if (isset($_POST['crear_admin'])) {
        $nombre = "Administrador";
        $correo = "admin@chillpass.com";
        $password = password_hash("admin123", PASSWORD_DEFAULT);
        $rol = "administrador";
        
        // Verificar si ya existe
        $check_query = "SELECT id FROM usuarios WHERE correo = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            echo "<div style='background: #fff3cd; color: #856404; padding: 10px; 
                        border: 1px solid #ffeaa7; border-radius: 5px; margin: 10px 0;'>
                    ⚠️ El usuario admin@chillpass.com ya existe
                  </div>";
        } else {
            $insert_query = "INSERT INTO usuarios (nombre, correo, password, rol) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("ssss", $nombre, $correo, $password, $rol);
            
            if ($stmt->execute()) {
                echo "<div style='background: #d4edda; color: #155724; padding: 10px; 
                            border: 1px solid #c3e6cb; border-radius: 5px; margin: 10px 0;'>
                        ✅ Usuario administrador creado exitosamente<br>
                        <strong>Correo:</strong> admin@chillpass.com<br>
                        <strong>Contraseña:</strong> admin123
                      </div>";
                echo "<script>setTimeout(() => location.reload(), 2000);</script>";
            }
        }
    }
    
    echo "<form method='post'>";
    echo "<button type='submit' name='crear_admin' 
                style='background: #dc3545; color: white; padding: 10px 20px; 
                       border: none; border-radius: 5px; cursor: pointer;'>
            🔧 Crear Usuario Admin
          </button>";
    echo "</form>";
    
    echo "<hr>";
    echo "<div style='margin: 20px 0;'>";
    echo "<a href='debug_sesion.php' style='background: #007bff; color: white; 
                padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px;'>
            🔍 Ver Debug de Sesión</a>";
    echo "<a href='../public/login.php' style='background: #28a745; color: white; 
                padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px;'>
            🔐 Ir al Login</a>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 10px; 
                border: 1px solid #f5c6cb; border-radius: 5px; margin: 10px 0;'>
            ❌ Error de conexión: " . htmlspecialchars($e->getMessage()) . "
          </div>";
}
?>