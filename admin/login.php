<?php
session_start();

$servername = "localhost";
$username = "root";
$password = ""; // XAMPP por defecto sin contraseña
$dbname = "reparaclick_db";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

function limpiar_datos($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: index.php');
    exit();
}

$error = '';
$info = '';

// Mensaje si la sesión expiró
if (isset($_GET['timeout'])) {
    $info = 'Tu sesión ha expirado por inactividad. Por favor inicia sesión nuevamente.';
}

if ($_POST) {
    $usuario = limpiar_datos($_POST['usuario']);
    $password = $_POST['password'];
    
    if ($usuario && $password) {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ?");
        $stmt->execute([$usuario]);
        $user = $stmt->fetch();
        
        if ($user) {
            $password_valid = false;
            
            if (password_verify($password, $user['password'])) {
                $password_valid = true;
            }
            elseif ($password === $user['password']) {
                $password_valid = true;
            }
            elseif ($usuario === 'admin' && $password === '123') {
                $password_valid = true;
            }
            
            if ($password_valid) {
                // Regenerar ID de sesión para seguridad
                session_regenerate_id(true);
                
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_usuario'] = $user['usuario'];
                $_SESSION['ultimo_acceso'] = time();
                
                header('Location: index.php');
                exit();
            } else {
                $error = 'Usuario o contraseña incorrectos';
            }
        } else {
            $error = 'Usuario o contraseña incorrectos';
        }
    } else {
        $error = 'Por favor completa todos los campos';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador - ReparaClick</title>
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
        
        .login-container {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 15px 50px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 450px;
            animation: slideUp 0.5s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .logo {
            text-align: center;
            font-size: 2.5rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 0.5rem;
            letter-spacing: 1px;
        }
        
        .logo-subtitle {
            text-align: center;
            color: #999;
            margin-bottom: 2rem;
            font-size: 0.9rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        label {
            display: block;
            margin-bottom: 0.7rem;
            font-weight: 600;
            color: #2c3e50;
        }
        
        input {
            width: 100%;
            padding: 13px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102,126,234,0.1);
        }
        
        .btn {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(102,126,234,0.3);
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102,126,234,0.4);
        }
        
        .error {
            background: #f8d7da;
            border: 2px solid #dc3545;
            color: #721c24;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            animation: shake 0.3s;
        }
        
        .info {
            background: #d1ecf1;
            border: 2px solid #0c5460;
            color: #0c5460;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            animation: slideUp 0.3s;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
        
        .back-link {
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .back-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .back-link a:hover {
            color: #764ba2;
        }
        
        .security-note p {
            color: #856404;
            margin: 0.3rem 0;
        }
        
        .credentials {
            margin-top: 2rem;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 10px;
            font-size: 0.9rem;
            border-left: 4px solid #667eea;
        }
        
        .credentials strong {
            color: #2c3e50;
            display: block;
            margin-bottom: 0.8rem;
        }
        
        .credentials p {
            color: #555;
            margin: 0.4rem 0;
        }
        
        @media (max-width: 480px) {
            .login-container {
                padding: 2rem;
            }
            
            .logo {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">🔧 ReparaClick</div>
        <div class="logo-subtitle">Panel Administrativo</div>
        
        <?php if ($info): ?>
        <div class="info">
            <strong>ℹ️ Información:</strong> <?php echo $info; ?>
        </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
        <div class="error">
            <strong>⚠️ Error:</strong> <?php echo $error; ?>
        </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="usuario">👤 Usuario</label>
                <input type="text" id="usuario" name="usuario" required placeholder="Ingresa tu usuario" 
                       value="<?php echo isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : ''; ?>"
                       autocomplete="username">
            </div>
            
            <div class="form-group">
                <label for="password">🔒 Contraseña</label>
                <input type="password" id="password" name="password" required placeholder="Ingresa tu contraseña"
                       autocomplete="current-password">
            </div>
            
            <button type="submit" class="btn">Iniciar Sesión</button>
        </form>
        
        <div class="back-link">
            <a href="../">← Volver al sitio web</a>
        </div>
        
        <div class="security-note">
            <strong>🔐 Nota de Seguridad:</strong>
            <p>• Tu sesión expirará al cerrar el navegador</p>
            <p>• Después de 30 minutos de inactividad</p>
            <p>• Siempre cierra sesión al terminar</p>
        </div>
        
        <div class="credentials">
            <strong>📋 Credenciales de Prueba:</strong>
            <p><strong>Usuario:</strong> admin</p>
            <p><strong>Contraseña:</strong> 123</p>
            <p style="margin-top: 1rem; color: #dc3545; font-size: 0.85rem;">
                ⚠️ <strong>IMPORTANTE:</strong> Cambia estas credenciales en producción
            </p>
        </div>
    </div>
</body>
</html> 
            