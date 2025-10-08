<?php
// php/logout.php
require_once '../classes/SessionManager.php';

SessionManager::logout();

// Redirigir al login con mensaje de despedida
header('Location: ../public/login.php?success=' . urlencode('Sesión cerrada correctamente'));
exit();
?>