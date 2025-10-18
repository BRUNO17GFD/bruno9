<?php
include '../config.php';
verificar_sesion();

$mensaje = '';

if (isset($_GET['accion']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $accion = $_GET['accion'];
    
    switch($accion) {
        case 'confirmar':
            $stmt = $pdo->prepare("UPDATE citas SET estado = 'confirmada' WHERE id = ?");
            $stmt->execute([$id]);
            $mensaje = "Cita confirmada exitosamente";
            break;
        case 'completar':
            $stmt = $pdo->prepare("UPDATE citas SET estado = 'completada' WHERE id = ?");
            $stmt->execute([$id]);
            $mensaje = "Cita marcada como completada";
            break;
        case 'cancelar':
            $stmt = $pdo->prepare("UPDATE citas SET estado = 'cancelada' WHERE id = ?");
            $stmt->execute([$id]);
            $mensaje = "Cita cancelada";
            break;
        case 'eliminar':
            $stmt = $pdo->prepare("DELETE FROM citas WHERE id = ?");
            $stmt->execute([$id]);
            $mensaje = "Cita eliminada";
            break;
    }
}

$filtro = isset($_GET['estado']) ? $_GET['estado'] : '';
$buscar = isset($_GET['buscar']) ? $_GET['buscar'] : '';

$sql = "SELECT * FROM citas WHERE 1=1";
$params = [];

if ($filtro) {
    $sql .= " AND estado = ?";
    $params[] = $filtro;
}

if ($buscar) {
    $sql .= " AND (nombre LIKE ? OR email LIKE ? OR telefono LIKE ?)";
    $params[] = "%$buscar%";
    $params[] = "%$buscar%";
    $params[] = "%$buscar%";
}

$sql .= " ORDER BY fecha DESC, hora DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$citas = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Citas - ReparaClick</title>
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
        
        .filters {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .filters select,
        .filters input {
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.3s;
        }
        
        .filters select:focus,
        .filters input:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52,152,219,0.1);
        }
        
        .filters button {
            padding: 0.8rem 1.5rem;
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
            box-shadow: 0 2px 8px rgba(52,152,219,0.2);
        }
        
        .filters button:hover {
            transform: translateY(-2px);
        }
        
        .filters a.btn {
            display: inline-flex;
            align-items: center;
        }
        
        .mensaje {
            padding: 1rem;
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
        
        table {
            width: 100%;
            border-collapse: collapse;
            overflow-x: auto;
        }
        
        table th, table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #ecf0f1;
        }
        
        table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        
        table tr:hover {
            background: #f8f9fa;
        }
        
        .estado {
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
        }
        
        .estado.pendiente {
            background: #fff3cd;
            color: #856404;
        }
        
        .estado.confirmada {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .estado.completada {
            background: #d4edda;
            color: #155724;
        }
        
        .estado.cancelada {
            background: #f8d7da;
            color: #721c24;
        }
        
        .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            margin: 0.2rem;
            font-size: 0.85rem;
            transition: all 0.3s;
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
        
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            animation: fadeIn 0.3s;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 12px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s;
        }
        
        .close:hover {
            color: #000;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #eee;
        }
        
        .info-label {
            font-weight: bold;
            min-width: 120px;
            color: #2c3e50;
        }
        
        .info-value {
            flex: 1;
            color: #666;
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
            
            .filters {
                grid-template-columns: 1fr;
            }
            
            table {
                font-size: 0.85rem;
            }
            
            table th, table td {
                padding: 0.7rem;
            }
            
            .btn {
                padding: 0.4rem 0.8rem;
                font-size: 0.75rem;
                margin: 0.1rem;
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
                <li><a href="citas.php" class="active">Gestionar Citas</a></li>
                <li><a href="trabajos.php">Gestionar Trabajos</a></li>
                <li><a href="../" target="_blank">Ver Sitio Web</a></li>
            </ul>
        </nav>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Gestión de Citas</h1>
            <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
        </div>

        <div class="card">
            <?php if ($mensaje): ?>
            <div class="mensaje <?php echo strpos($mensaje, 'Error') !== false ? 'error' : ''; ?>">
                ✓ <?php echo $mensaje; ?>
            </div>
            <?php endif; ?>
            
            <form method="GET" class="filters">
                <select name="estado">
                    <option value="">Todos los estados</option>
                    <option value="pendiente" <?php echo $filtro === 'pendiente' ? 'selected' : ''; ?>>Pendientes</option>
                    <option value="confirmada" <?php echo $filtro === 'confirmada' ? 'selected' : ''; ?>>Confirmadas</option>
                    <option value="completada" <?php echo $filtro === 'completada' ? 'selected' : ''; ?>>Completadas</option>
                    <option value="cancelada" <?php echo $filtro === 'cancelada' ? 'selected' : ''; ?>>Canceladas</option>
                </select>
                
                <input type="text" name="buscar" placeholder="Buscar por nombre, email o teléfono..." value="<?php echo htmlspecialchars($buscar); ?>">
                
                <button type="submit">Filtrar</button>
                <a href="citas.php" class="btn btn-warning">Limpiar</a>
            </form>

            <?php if ($citas): ?>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Servicio</th>
                            <th>Estado</th>
                            <th>Garantía</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($citas as $cita): ?>
                        <tr>
                            <td><strong>#<?php echo $cita['id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($cita['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($cita['telefono']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($cita['fecha'])); ?></td>
                            <td><?php echo date('H:i', strtotime($cita['hora'])); ?></td>
                            <td><?php echo htmlspecialchars($cita['tipo_servicio']); ?></td>
                            <td><span class="estado <?php echo $cita['estado']; ?>"><?php echo ucfirst($cita['estado']); ?></span></td>
                            <td><?php echo $cita['garantia']; ?> días</td>
                            <td>
                                <button onclick="verDetalle(<?php echo $cita['id']; ?>)" class="btn btn-primary">Ver</button>
                                
                                <?php if ($cita['estado'] === 'pendiente'): ?>
                                    <a href="?accion=confirmar&id=<?php echo $cita['id']; ?>" class="btn btn-success" onclick="return confirm('¿Confirmar esta cita?')">Confirmar</a>
                                <?php endif; ?>
                                
                                <?php if ($cita['estado'] === 'confirmada'): ?>
                                    <a href="?accion=completar&id=<?php echo $cita['id']; ?>" class="btn btn-success" onclick="return confirm('¿Marcar como completada?')">Completar</a>
                                <?php endif; ?>
                                
                                <?php if ($cita['estado'] !== 'cancelada'): ?>
                                    <a href="?accion=cancelar&id=<?php echo $cita['id']; ?>" class="btn btn-warning" onclick="return confirm('¿Cancelar esta cita?')">Cancelar</a>
                                <?php endif; ?>
                                
                                <a href="?accion=eliminar&id=<?php echo $cita['id']; ?>" class="btn btn-danger" onclick="return confirm('¿Eliminar permanentemente? Esta acción no se puede deshacer.')">Eliminar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="no-data">No se encontraron citas con los filtros aplicados.</div>
            <?php endif; ?>
        </div>
    </div>

    <div id="modalDetalle" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Detalles de la Cita</h2>
            <div id="contenidoDetalle"></div>
        </div>
    </div>

    <script>
        const citasData = <?php echo json_encode($citas); ?>;
        
        function verDetalle(id) {
            const cita = citasData.find(c => c.id == id);
            if (!cita) return;
            
            const contenido = `
                <div class="info-row">
                    <div class="info-label">ID:</div>
                    <div class="info-value">${cita.id}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Nombre:</div>
                    <div class="info-value">${cita.nombre}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Teléfono:</div>
                    <div class="info-value">${cita.telefono}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Email:</div>
                    <div class="info-value">${cita.email}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Fecha:</div>
                    <div class="info-value">${new Date(cita.fecha).toLocaleDateString('es-ES')}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Hora:</div>
                    <div class="info-value">${cita.hora}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Servicio:</div>
                    <div class="info-value">${cita.tipo_servicio}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Descripción:</div>
                    <div class="info-value">${cita.descripcion || 'Sin descripción'}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Estado:</div>
                    <div class="info-value"><span class="estado ${cita.estado}">${cita.estado.charAt(0).toUpperCase() + cita.estado.slice(1)}</span></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Garantía:</div>
                    <div class="info-value">${cita.garantia} días</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Fecha de registro:</div>
                    <div class="info-value">${new Date(cita.fecha_creacion).toLocaleString('es-ES')}</div>
                </div>
            `;
            
            document.getElementById('contenidoDetalle').innerHTML = contenido;
            document.getElementById('modalDetalle').style.display = 'block';
        }
        
        document.querySelector('.close').onclick = function() {
            document.getElementById('modalDetalle').style.display = 'none';
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('modalDetalle');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>