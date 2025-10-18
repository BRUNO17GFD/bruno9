<?php
include 'config.php';

// Obtener trabajos para la galería
$stmt = $pdo->query("SELECT * FROM trabajos WHERE activo = 1 ORDER BY fecha_creacion DESC LIMIT 6");
$trabajos = $stmt->fetchAll();

// Variables para los formularios
$mensaje = '';
$mensaje_consulta = '';
$cita_encontrada = null;

// Procesar formulario de consulta de cita
if (isset($_POST['accion']) && $_POST['accion'] === 'consultar') {
    $email = limpiar_datos($_POST['email_consulta']);
    $telefono = limpiar_datos($_POST['telefono_consulta']);
    
    if ($email && $telefono) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM citas WHERE email = ? AND telefono = ? ORDER BY fecha_creacion DESC LIMIT 1");
            $stmt->execute([$email, $telefono]);
            $cita_encontrada = $stmt->fetch();
            
            if (!$cita_encontrada) {
                $mensaje_consulta = "No se encontró ninguna cita con esos datos. Verifica tu email y teléfono.";
            }
        } catch(PDOException $e) {
            $mensaje_consulta = "Error al consultar la base de datos. Inténtalo de nuevo.";
        }
    } else {
        $mensaje_consulta = "Por favor completa todos los campos.";
    }
}

// Procesar formulario de nueva cita
if (isset($_POST['accion']) && $_POST['accion'] === 'nueva_cita') {
    $nombre = limpiar_datos($_POST['nombre']);
    $telefono = limpiar_datos($_POST['telefono']);
    $email = limpiar_datos($_POST['email']);
    $fecha = limpiar_datos($_POST['fecha']);
    $hora = limpiar_datos($_POST['hora']);
    $tipo_servicio = limpiar_datos($_POST['tipo_servicio']);
    $descripcion = limpiar_datos($_POST['descripcion']);
    
    if ($nombre && $telefono && $email && $fecha && $hora && $tipo_servicio) {
        try {
            $stmt_check = $pdo->prepare("SELECT COUNT(*) as citas_existentes FROM citas WHERE fecha = ? AND hora = ? AND estado IN ('pendiente', 'confirmada')");
            $stmt_check->execute([$fecha, $hora]);
            $resultado = $stmt_check->fetch();
            
            if ($resultado['citas_existentes'] > 0) {
                $mensaje = "Error: Ya hay una cita programada para el " . date('d/m/Y', strtotime($fecha)) . " a las " . date('H:i', strtotime($hora)) . ". Por favor selecciona otro horario.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO citas (nombre, telefono, email, fecha, hora, tipo_servicio, descripcion) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$nombre, $telefono, $email, $fecha, $hora, $tipo_servicio, $descripcion]);
                $mensaje = "¡Cita agendada exitosamente para el " . date('d/m/Y', strtotime($fecha)) . " a las " . date('H:i', strtotime($hora)) . "! Te contactaremos pronto para confirmar.";
            }
        } catch(PDOException $e) {
            $mensaje = "Error al agendar la cita. Inténtalo de nuevo.";
        }
    } else {
        $mensaje = "Por favor completa todos los campos obligatorios.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ReparaClick - Reparación de Computadoras</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            letter-spacing: 1px;
        }
        
        nav ul {
            list-style: none;
            display: flex;
            gap: 2rem;
        }
        
        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            padding: 0.5rem 1rem;
            border-radius: 5px;
        }
        
        nav a:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }
        
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 180px 0 120px;
            margin-top: 70px;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }
        
        .btn {
            display: inline-block;
            background: #ff6b6b;
            color: white;
            padding: 13px 32px;
            border: none;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            cursor: pointer;
            margin: 0 0.5rem;
            box-shadow: 0 4px 15px rgba(255,107,107,0.3);
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255,107,107,0.4);
        }
        
        section {
            padding: 80px 0;
        }
        
        h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2c3e50;
        }
        
        .servicios {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .servicio {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
            transition: all 0.3s;
            border-top: 4px solid #667eea;
        }
        
        .servicio:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .servicio h3 {
            color: #667eea;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }
        
        .galeria {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }
        
        .trabajo {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        
        .trabajo:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }
        
        .trabajo img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .trabajo-content {
            padding: 1.5rem;
        }
        
        .formulario-cita, .formulario-consulta {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        label {
            display: block;
            margin-bottom: 0.7rem;
            font-weight: bold;
            color: #2c3e50;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }
        
        textarea {
            height: 100px;
            resize: vertical;
        }
        
        .mensaje {
            padding: 1.2rem;
            margin: 1rem 0;
            border-radius: 8px;
            background: #d4edda;
            border-left: 4px solid #28a745;
            color: #155724;
        }
        
        .mensaje.error {
            background: #f8d7da;
            border-left-color: #dc3545;
            color: #721c24;
        }
        
        .tabs {
            display: flex;
            margin-bottom: 2rem;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .tab-button {
            flex: 1;
            padding: 1rem;
            background: #f8f9fa;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
            font-size: 1rem;
        }
        
        .tab-button.active {
            background: #667eea;
            color: white;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .cita-info {
            background: #f8f9fa;
            padding: 2.5rem;
            border-radius: 15px;
            margin-top: 2rem;
        }
        
        .info-grid {
            display: grid;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .info-item {
            display: flex;
            padding: 1rem;
            background: white;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        
        .info-label {
            font-weight: bold;
            min-width: 150px;
            color: #2c3e50;
        }
        
        .info-value {
            flex: 1;
            color: #555;
        }
        
        .estado-badge {
            padding: 0.7rem 1.5rem;
            border-radius: 30px;
            font-weight: bold;
            text-align: center;
            margin: 1rem 0;
            display: inline-block;
        }
        
        .estado-pendiente {
            background: #fff3cd;
            color: #856404;
        }
        
        .estado-confirmada {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .estado-completada {
            background: #d4edda;
            color: #155724;
        }
        
        .estado-cancelada {
            background: #f8d7da;
            color: #721c24;
        }
        
        .estado-info {
            background: #e3f2fd;
            padding: 1.5rem;
            border-radius: 8px;
            margin-top: 1rem;
            border-left: 4px solid #2196f3;
        }
        
        .estado-info h4 {
            color: #1976d2;
            margin-bottom: 0.5rem;
        }
        
        .estado-info p {
            color: #666;
            margin-bottom: 0.5rem;
        }
        
        footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 2rem 0;
        }
        
        .admin-link {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #667eea;
            color: white;
            padding: 12px;
            border-radius: 50%;
            text-decoration: none;
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: all 0.3s;
        }
        
        .admin-link:hover {
            transform: scale(1.1);
            background: #764ba2;
        }
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero {
                padding: 120px 0 80px;
            }
            
            nav ul {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .tabs {
                flex-direction: column;
            }
            
            .info-item {
                flex-direction: column;
            }
            
            .info-label {
                min-width: auto;
                margin-bottom: 0.3rem;
            }
            
            section {
                padding: 50px 0;
            }
            
            h2 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <nav class="container">
            <div class="logo">ReparaClick</div>
            <ul>
                <li><a href="#inicio">Inicio</a></li>
                <li><a href="#servicios">Servicios</a></li>
                <li><a href="#trabajos">Trabajos</a></li>
                <li><a href="#citas">Citas</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero" id="inicio">
        <div class="container">
            <h1>Reparación Profesional de Computadoras</h1>
            <p>Expertos en reparación de laptops, PCs, móviles y más</p>
            <div>
                <a href="#citas" class="btn">Gestionar Citas</a>
            </div>
        </div>
    </section>

    <section id="servicios">
        <div class="container">
            <h2>Nuestros Servicios</h2>
            <div class="servicios">
                <div class="servicio">
                    <h3>⚙️ Reparación de Laptops</h3>
                    <p>Cambio de pantallas, teclados, baterías y componentes internos</p>
                </div>
                <div class="servicio">
                    <h3>🖥️ Mantenimiento de PCs</h3>
                    <p>Limpieza, actualización de hardware y optimización del sistema</p>
                </div>
                <div class="servicio">
                    <h3>📱 Reparación de Móviles</h3>
                    <p>Pantallas, baterías, cámaras y problemas de software</p>
                </div>
            </div>
        </div>
    </section>

    <section id="trabajos">
        <div class="container">
            <h2>Nuestros Trabajos</h2>
            <div class="galeria">
                <?php foreach ($trabajos as $trabajo): ?>
                <div class="trabajo">
                    <img src="images/<?php echo htmlspecialchars($trabajo['imagen']); ?>" alt="<?php echo htmlspecialchars($trabajo['titulo']); ?>">
                    <div class="trabajo-content">
                        <h3><?php echo htmlspecialchars($trabajo['titulo']); ?></h3>
                        <p><?php echo htmlspecialchars($trabajo['descripcion']); ?></p>
                        <small>Categoría: <?php echo htmlspecialchars($trabajo['categoria']); ?></small>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="citas">
        <div class="container">
            <h2>Gestión de Citas</h2>
            
            <div class="tabs">
                <button class="tab-button active" onclick="showTab('nueva')">Agendar Nueva Cita</button>
                <button class="tab-button" onclick="showTab('consultar')">Consultar Mi Cita</button>
            </div>
            
            <!-- Tab Agendar Nueva Cita -->
            <div id="nueva-tab" class="tab-content active">
                <?php if ($mensaje): ?>
                <div class="mensaje <?php echo strpos($mensaje, 'Error') !== false ? 'error' : ''; ?>">
                    <?php echo $mensaje; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" class="formulario-cita">
                    <input type="hidden" name="accion" value="nueva_cita">
                    
                    <div class="form-group">
                        <label for="nombre">Nombre Completo *</label>
                        <input type="text" id="nombre" name="nombre" required onkeypress="return /[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/.test(String.fromCharCode(event.which))" placeholder="Tu nombre completo">
                    </div>
                    
                    <div class="form-group">
                        <label for="telefono">Teléfono *</label>
                        <input type="tel" id="telefono" name="telefono" required placeholder="123-456-7890">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required placeholder="tu@correo.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="fecha">Fecha Preferida *</label>
                        <input type="date" id="fecha" name="fecha" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="hora">Hora Preferida *</label>
                        <input type="time" id="hora" name="hora" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="tipo_servicio">Tipo de Servicio *</label>
                        <select id="tipo_servicio" name="tipo_servicio" required>
                            <option value="">Seleccionar...</option>
                            <option value="Reparación Laptop">Reparación Laptop</option>
                            <option value="Reparación PC">Reparación PC</option>
                            <option value="Reparación Móvil">Reparación Móvil</option>
                            <option value="Mantenimiento">Mantenimiento</option>
                            <option value="Diagnóstico">Diagnóstico</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="descripcion">Descripción del Problema</label>
                        <textarea id="descripcion" name="descripcion" placeholder="Describe el problema o servicio que necesitas..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn">Agendar Cita</button>
                </form>
            </div>
            
            <!-- Tab Consultar Cita -->
            <div id="consultar-tab" class="tab-content">
                <?php if ($mensaje_consulta && !$cita_encontrada): ?>
                <div class="mensaje error"><?php echo $mensaje_consulta; ?></div>
                <?php endif; ?>
                
                <form method="POST" class="formulario-consulta">
                    <input type="hidden" name="accion" value="consultar">
                    
                    <h3 style="text-align: center; margin-bottom: 1.5rem; color: #2c3e50;">Consultar Estado de Mi Cita</h3>
                    
                    <div class="form-group">
                        <label for="email_consulta">Email registrado</label>
                        <input type="email" id="email_consulta" name="email_consulta" required 
                               value="<?php echo isset($_POST['email_consulta']) ? htmlspecialchars($_POST['email_consulta']) : ''; ?>"
                               placeholder="ejemplo@correo.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="telefono_consulta">Número de teléfono</label>
                        <input type="tel" id="telefono_consulta" name="telefono_consulta" required
                               value="<?php echo isset($_POST['telefono_consulta']) ? htmlspecialchars($_POST['telefono_consulta']) : ''; ?>"
                               placeholder="Ej: 123-456-7890">
                    </div>
                    
                    <button type="submit" class="btn">Consultar Cita</button>
                </form>
                
                <?php if ($cita_encontrada): ?>
                <div class="cita-info">
                    <h3>Información de tu Cita</h3>
                    
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">ID de Cita:</div>
                            <div class="info-value">#<?php echo $cita_encontrada['id']; ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Nombre:</div>
                            <div class="info-value"><?php echo htmlspecialchars($cita_encontrada['nombre']); ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Fecha programada:</div>
                            <div class="info-value"><?php echo date('d/m/Y', strtotime($cita_encontrada['fecha'])); ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Hora programada:</div>
                            <div class="info-value"><?php echo date('H:i', strtotime($cita_encontrada['hora'])); ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Tipo de servicio:</div>
                            <div class="info-value"><?php echo htmlspecialchars($cita_encontrada['tipo_servicio']); ?></div>
                        </div>
                        
                        <?php if ($cita_encontrada['descripcion']): ?>
                        <div class="info-item">
                            <div class="info-label">Descripción:</div>
                            <div class="info-value"><?php echo htmlspecialchars($cita_encontrada['descripcion']); ?></div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="info-item">
                            <div class="info-label">Garantía:</div>
                            <div class="info-value"><?php echo $cita_encontrada['garantia']; ?> días</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Fecha de registro:</div>
                            <div class="info-value"><?php echo date('d/m/Y H:i', strtotime($cita_encontrada['fecha_creacion'])); ?></div>
                        </div>
                    </div>
                    
                    <div class="estado-badge estado-<?php echo $cita_encontrada['estado']; ?>">
                        Estado: <?php echo ucfirst($cita_encontrada['estado']); ?>
                    </div>
                    
                    <div class="estado-info">
                        <?php 
                        switch($cita_encontrada['estado']) {
                            case 'pendiente':
                                echo '<h4>Tu cita está pendiente de confirmación</h4>';
                                echo '<p>• Hemos recibido tu solicitud de cita</p>';
                                echo '<p>• Nos pondremos en contacto contigo pronto para confirmar</p>';
                                echo '<p>• Normalmente confirmamos las citas dentro de 24 horas</p>';
                                break;
                            case 'confirmada':
                                echo '<h4>¡Tu cita ha sido confirmada!</h4>';
                                echo '<p>• Tu cita está confirmada para la fecha y hora programada</p>';
                                echo '<p>• Por favor llega 10 minutos antes de tu cita</p>';
                                echo '<p>• Trae tu dispositivo y cualquier accesorio relacionado</p>';
                                break;
                            case 'completada':
                                echo '<h4>Servicio completado</h4>';
                                echo '<p>• El servicio ha sido completado exitosamente</p>';
                                echo '<p>• Tu dispositivo está listo para recoger</p>';
                                echo '<p>• Recuerda que tienes ' . $cita_encontrada['garantia'] . ' días de garantía</p>';
                                break;
                            case 'cancelada':
                                echo '<h4>Cita cancelada</h4>';
                                echo '<p>• Esta cita ha sido cancelada</p>';
                                echo '<p>• Si necesitas reprogramar, puedes agendar una nueva cita</p>';
                                echo '<p>• Contáctanos si tienes alguna pregunta</p>';
                                break;
                        }
                        ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 ReparaClick. Todos los derechos reservados.</p>
        </div>
    </footer>

    <a href="admin/" class="admin-link" title="Panel Administrador">⚙️</a>
    
    <script>
        function showTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('active');
            });
            
            document.getElementById(tabName + '-tab').classList.add('active');
            event.target.classList.add('active');
        }
        
        // Validar que el campo nombre solo acepte letras
        document.getElementById('nombre').addEventListener('keypress', function(e) {
            const char = String.fromCharCode(e.which);
            if (!(/[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/.test(char))) {
                e.preventDefault();
            }
        });
        
        <?php if ($cita_encontrada): ?>
        showTab('consultar');
        document.querySelector('[onclick="showTab(\'consultar\')"]').classList.add('active');
        document.querySelector('[onclick="showTab(\'nueva\')"]').classList.remove('active');
        <?php endif; ?>
    </script>
</body>
</html>