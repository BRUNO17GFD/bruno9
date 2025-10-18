<?php
// config.php - Configuración de base de datos para XAMPP
$servername = "localhost";
$username = "root";
$password = ""; // XAMPP por defecto no tiene contraseña
$dbname = "reparaclick_db";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Función para limpiar datos de entrada
function limpiar_datos($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Verificar si el usuario está logueado
function verificar_sesion() {
    // Configuración de sesión segura
    if (session_status() == PHP_SESSION_NONE) {
        ini_set('session.cookie_lifetime', 0); // La cookie expira al cerrar el navegador
        ini_set('session.gc_maxlifetime', 3600); // Sesión expira después de 1 hora de inactividad
        session_start();
    }
    
    // Verificar si la sesión existe y es válida
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: login.php');
        exit();
    }
    
    // Verificar tiempo de inactividad (30 minutos)
    if (isset($_SESSION['ultimo_acceso'])) {
        $tiempo_inactivo = time() - $_SESSION['ultimo_acceso'];
        if ($tiempo_inactivo > 1800) { // 30 minutos
            session_destroy();
            header('Location: login.php?timeout=1');
            exit();
        }
    }
    
    // Actualizar tiempo de último acceso
    $_SESSION['ultimo_acceso'] = time();
}
?>