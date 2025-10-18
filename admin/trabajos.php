<?php
include '../config.php';
verificar_sesion();

$mensaje = '';

// Procesar formulario de nuevo trabajo
if ($_POST && isset($_POST['accion']) && $_POST['accion'] === 'nuevo') {
    $titulo = limpiar_datos($_POST['titulo']);
    $descripcion = limpiar_datos($_POST['descripcion']);
    $categoria = limpiar_datos($_POST['categoria']);
    $fecha_trabajo = limpiar_datos($_POST['fecha_trabajo']);
    
    // Manejar subida de imagen
    $imagen = '';
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
        $upload_dir = '../images/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            $imagen = time() . '_' . basename($_FILES['imagen']['name']);
            $target_file = $upload_dir . $imagen;
            
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $target_file)) {
                // Imagen subida exitosamente
            } else {
                $mensaje = 'Error al subir la imagen';
            }
        } else {
            $mensaje = 'Formato de imagen no válido. Use JPG, PNG o GIF.';
        }
    } else {
        $imagen = 'default.jpg';
    }
    
    if (!$mensaje && $titulo && $descripcion && $categoria && $fecha_trabajo) {
        try {
            $stmt = $pdo->prepare("INSERT INTO trabajos (titulo, descripcion, imagen, categoria, fecha_trabajo) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$titulo, $descripcion, $imagen, $categoria, $fecha_trabajo]);
            $mensaje = 'Trabajo agregado exitosamente';
        } catch(PDOException $e) {
            $mensaje = 'Error al agregar el trabajo';
        }
    } elseif (!$mensaje) {
        $mensaje = 'Por favor completa todos los campos';
    }
}

// Procesar eliminación
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $stmt = $pdo->prepare("DELETE FROM trabajos WHERE id = ?");
    $stmt->execute([$id]);
    $mensaje = 'Trabajo eliminado exitosamente';
}

// Procesar toggle activo/inactivo
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $stmt = $pdo->prepare("UPDATE trabajos SET activo = NOT activo WHERE id = ?");
    $stmt->execute([$id]);
    $mensaje = 'Estado del trabajo actualizado';
}

// Obtener todos los trabajos
$stmt = $pdo->query("SELECT * FROM trabajos ORDER BY fecha_creacion DESC");
$trabajos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Trabajos - ReparaClick</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            color: #333;
        }
        
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 2rem 0;
            z-index: 1000;
            overflow-y: auto;
        }
        
        .sidebar h2 {
            text-align: center;
            margin-bottom: 0.5rem;
            color: #ecf0f1;
            font-size: 1.5rem;
            letter-spacing: 1px;
        }
        
        .sidebar-subtitle {
            text-align: center;
            font-size: 0.8rem;
            color: #95a5a6;
            margin-bottom: 2rem;
        }
        
        .sidebar nav ul {
            list-style: none;
        }
        
        .sidebar nav a {
            display: block;
            color: #bdc3c7;
            text-decoration: none;
            padding: 1.2rem 2rem;
            border-left: 4px solid transparent;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .sidebar nav a:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: #3498db;
            padding-left: 2.5rem;
        }
        
        .sidebar nav a.active {
            background: #3498db;
            color: white;
            border-left-color: #2980b9;
        }
        
        .main-content {
            margin-left: 260px;
            padding: 2rem;
        }
        
        .header {
            background: white;
            padding: 1.5rem 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            color: #2c3e50;
            font-size: 1.8rem;
        }
        
        .logout-btn {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
            padding: 0.7rem 1.5rem;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(231,76,60,0.2);
        }
        
        .logout-btn:hover {
            transform: translateY(-2px);
        }
        
        .card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .card h2 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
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
        
        .btn {
            display: inline-block;
            padding: 0.7rem 1.5rem;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin: 0.2rem;
            font-size: 0.95rem;
        }
        
        .btn-primary {
            background: #3498db;
            color: white;
            box-shadow: 0 2px 6px rgba(52,152,219,0.2);
        }
        
        .btn-success {
            background: #2ecc71;
            color: white;
            box-shadow: 0 2px 6px rgba(46,204,113,0.2);
        }
        
        .btn-warning {
            background: #f39c12;
            color: white;
            box-shadow: 0 2px 6px rgba(243,156,18,0.2);
        }
        
        .btn-danger {
            background: #e74c3c;
            color: white;
            box-shadow: 0 2px 6px rgba(231,76,60,0.2);
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px currentColor;
        }
        
        .mensaje {
            padding: 1.2rem;
            margin-bottom: 1.5rem;
            border-radius: 8px;
            background: #d4edda;
            border-left: 4px solid #28a745;
            color: #155724;
            font-weight: 500;
        }
        
        .mensaje.error {
            background: #f8d7da;
            border-left-color: #dc3545;
            color: #721c24;
        }
        
        .trabajos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .trabajo-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        
        .trabajo-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }
        
        .trabajo-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }
        
        .trabajo-content {
            padding: 1.8rem;
        }
        
        .trabajo-title {
            font-size: 1.3rem;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 0.8rem;
        }
        
        .trabajo-categoria {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            display: inline-block;
            margin-bottom: 1rem;
            font-weight: 600;
        }
        
        .trabajo-descripcion {
            color: #666;
            margin-bottom: 1.2rem;
            line-height: 1.6;
        }
        
        .trabajo-fecha {
            color: #999;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            font-weight: 500;
        }
        
        .trabajo-estado {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
            margin-bottom: 1.2rem;
            display: inline-block;
        }
        
        .estado-activo {
            background: #d4edda;
            color: #155724;
        }
        
        .estado-inactivo {
            background: #f8d7da;
            color: #721c24;
        }
        
        .trabajo-acciones {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .trabajo-acciones .btn {
            flex: 1;
            text-align: center;
            padding: 0.7rem;
            font-size: 0.85rem;
            min-width: 100px;
        }
        
        .file-upload-wrapper {
            position: relative;
        }
        
        .file-upload-wrapper small {
            display: block;
            margin-top: 0.5rem;
            color: #666;
            font-size: 0.85rem;
        }
        
        .no-data {
            text-align: center;
            color: #999;
            padding: 3rem;
            font-size: 1.1rem;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }
            
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
            
            .header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            
            .header h1 {
                font-size: 1.3rem;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .trabajos-grid {
                grid-template-columns: 1fr;
            }
            
            .trabajo-acciones {
                flex-direction: column;
            }
            
            .trabajo-acciones .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>ReparaClick</h2>
        <div class="sidebar-subtitle">Admin Panel</div>
        <nav>
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="citas.php">Gestionar Citas</a></li>
                <li><a href="trabajos.php" class="active">Gestionar Trabajos</a></li>
                <li><a href="../" target="_blank">Ver Sitio Web</a></li>
            </ul>
        </nav>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Gestión de Trabajos</h1>
            <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
        </div>

        <!-- Formulario para agregar nuevo trabajo -->
        <div class="card">
            <h2>Agregar Nuevo Trabajo</h2>
            
            <?php if ($mensaje): ?>
            <div class="mensaje <?php echo (strpos($mensaje, 'Error') !== false || strpos($mensaje, 'no válido') !== false) ? 'error' : ''; ?>">
                ✓ <?php echo $mensaje; ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="accion" value="nuevo">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="titulo">Título del Trabajo *</label>
                        <input type="text" id="titulo" name="titulo" required placeholder="Ej: Reparación de Laptop HP">
                    </div>
                    
                    <div class="form-group">
                        <label for="categoria">Categoría *</label>
                        <select id="categoria" name="categoria" required>
                            <option value="">Seleccionar...</option>
                            <option value="Laptops">Laptops</option>
                            <option value="PC Escritorio">PC Escritorio</option>
                            <option value="Móviles">Móviles</option>
                            <option value="Tablets">Tablets</option>
                            <option value="Accesorios">Accesorios</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="descripcion">Descripción *</label>
                    <textarea id="descripcion" name="descripcion" required placeholder="Describe el trabajo realizado..."></textarea>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="fecha_trabajo">Fecha del Trabajo *</label>
                        <input type="date" id="fecha_trabajo" name="fecha_trabajo" required max="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="form-group file-upload-wrapper">
                        <label for="imagen">Imagen del Trabajo</label>
                        <input type="file" id="imagen" name="imagen" accept="image/*">
                        <small>Formatos permitidos: JPG, PNG, GIF (máx. 5MB)</small>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-success">✓ Agregar Trabajo</button>
            </form>
        </div>

        <!-- Lista de trabajos existentes -->
        <div class="card">
            <h2>Trabajos Existentes (<?php echo count($trabajos); ?>)</h2>
            
            <?php if ($trabajos): ?>
            <div class="trabajos-grid">
                <?php foreach ($trabajos as $trabajo): ?>
                <div class="trabajo-card">
                    <img src="../images/<?php echo htmlspecialchars($trabajo['imagen']); ?>" 
                         alt="<?php echo htmlspecialchars($trabajo['titulo']); ?>"
                         onerror="this.src='../images/default.jpg'">
                    
                    <div class="trabajo-content">
                        <div class="trabajo-title"><?php echo htmlspecialchars($trabajo['titulo']); ?></div>
                        
                        <div class="trabajo-categoria"><?php echo htmlspecialchars($trabajo['categoria']); ?></div>
                        
                        <div class="trabajo-descripcion"><?php echo htmlspecialchars($trabajo['descripcion']); ?></div>
                        
                        <div class="trabajo-fecha">
                            📅 Realizado: <?php echo date('d/m/Y', strtotime($trabajo['fecha_trabajo'])); ?>
                        </div>
                        
                        <div class="trabajo-estado <?php echo $trabajo['activo'] ? 'estado-activo' : 'estado-inactivo'; ?>">
                            <?php echo $trabajo['activo'] ? '✓ Visible' : '✗ Oculto'; ?>
                        </div>
                        
                        <div class="trabajo-acciones">
                            <a href="?toggle=<?php echo $trabajo['id']; ?>" 
                               class="btn <?php echo $trabajo['activo'] ? 'btn-warning' : 'btn-success'; ?>"
                               onclick="return confirm('¿Cambiar el estado de este trabajo?')">
                                <?php echo $trabajo['activo'] ? 'Ocultar' : 'Mostrar'; ?>
                            </a>
                            
                            <a href="?eliminar=<?php echo $trabajo['id']; ?>" 
                               class="btn btn-danger"
                               onclick="return confirm('¿Eliminar permanentemente este trabajo? Esta acción no se puede deshacer.')">
                                Eliminar
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="no-data">
                📂 No hay trabajos registrados aún.<br>
                Agrega el primer trabajo usando el formulario de arriba.
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Previsualizar imagen antes de subir
        document.getElementById('imagen').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validar tamaño (5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('La imagen es demasiado grande. El tamaño máximo es 5MB.');
                    this.value = '';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(event) {
                    // Crear preview si no existe
                    let preview = document.getElementById('image-preview');
                    if (!preview) {
                        preview = document.createElement('div');
                        preview.id = 'image-preview';
                        preview.style.marginTop = '15px';
                        preview.innerHTML = '<img style="max-width: 250px; max-height: 250px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">';
                        e.target.parentNode.appendChild(preview);
                    }
                    preview.querySelector('img').src = event.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
        
        // Establecer fecha por defecto a hoy
        document.getElementById('fecha_trabajo').value = new Date().toISOString().split('T')[0];
    </script>
</body>
</html>