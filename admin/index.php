<?php
include '../config.php';
verificar_sesion();

// Obtener estadísticas
$stmt = $pdo->query("SELECT COUNT(*) as total_citas FROM citas");
$total_citas = $stmt->fetch()['total_citas'];

$stmt = $pdo->query("SELECT COUNT(*) as citas_pendientes FROM citas WHERE estado = 'pendiente'");
$citas_pendientes = $stmt->fetch()['citas_pendientes'];

$stmt = $pdo->query("SELECT COUNT(*) as citas_confirmadas FROM citas WHERE estado = 'confirmada'");
$citas_confirmadas = $stmt->fetch()['citas_confirmadas'];

$stmt = $pdo->query("SELECT COUNT(*) as total_trabajos FROM trabajos WHERE activo = 1");
$total_trabajos = $stmt->fetch()['total_trabajos'];

// Obtener citas recientes
$stmt = $pdo->query("SELECT * FROM citas ORDER BY fecha_creacion DESC LIMIT 10");
$citas_recientes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - ReparaClick</title>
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
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .user-info span {
            color: #555;
            font-weight: 500;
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
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
            transition: all 0.3s;
            border-top: 4px solid #3498db;
        }
        
        .stat-card:nth-child(2) {
            border-top-color: #f39c12;
        }
        
        .stat-card:nth-child(3) {
            border-top-color: #2ecc71;
        }
        
        .stat-card:nth-child(4) {
            border-top-color: #9b59b6;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        
        .stat-card h3 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            color: #3498db;
        }
        
        .stat-card:nth-child(2) h3 {
            color: #f39c12;
        }
        
        .stat-card:nth-child(3) h3 {
            color: #2ecc71;
        }
        
        .stat-card:nth-child(4) h3 {
            color: #9b59b6;
        }
        
        .stat-card p {
            color: #7f8c8d;
            font-weight: 600;
            font-size: 1rem;
        }
        
        .card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .card h2 {
            margin-bottom: 1.5rem;
            color: #2c3e50;
            font-size: 1.5rem;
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
            padding: 0.6rem 1.3rem;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin: 0.3rem;
            font-size: 0.9rem;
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
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px currentColor;
        }
        
        .action-buttons {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 2px solid #ecf0f1;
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
            
            .stats {
                grid-template-columns: 1fr;
            }
            
            table {
                font-size: 0.85rem;
            }
            
            table th, table td {
                padding: 0.7rem;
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
                <li><a href="index.php" class="active">📊 Dashboard</a></li>
                <li><a href="citas.php">📅 Gestionar Citas</a></li>
                <li><a href="trabajos.php">🔧 Gestionar Trabajos</a></li>
                <li><a href="../" target="_blank">🌐 Ver Sitio Web</a></li>
            </ul>
        </nav>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Panel de Administración</h1>
            <div class="user-info">
                <span>👤 Bienvenido, <strong><?php echo $_SESSION['admin_usuario']; ?></strong></span>
                <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
            </div>
        </div>

        <div class="stats">
            <div class="stat-card">
                <h3><?php echo $total_citas; ?></h3>
                <p>📋 Total de Citas</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $citas_pendientes; ?></h3>
                <p>⏳ Citas Pendientes</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $citas_confirmadas; ?></h3>
                <p>✓ Citas Confirmadas</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $total_trabajos; ?></h3>
                <p>🛠️ Trabajos Publicados</p>
            </div>
        </div>

        <div class="card">
            <h2>Citas Recientes</h2>
            <?php if ($citas_recientes): ?>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Servicio</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($citas_recientes as $cita): ?>
                        <tr>
                            <td><strong>#<?php echo $cita['id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($cita['nombre']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($cita['fecha'])); ?></td>
                            <td><?php echo date('H:i', strtotime($cita['hora'])); ?></td>
                            <td><?php echo htmlspecialchars($cita['tipo_servicio']); ?></td>
                            <td><span class="estado <?php echo $cita['estado']; ?>"><?php echo ucfirst($cita['estado']); ?></span></td>
                            <td>
                                <a href="citas.php?id=<?php echo $cita['id']; ?>" class="btn btn-primary">Ver Detalles</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="no-data">
                📂 No hay citas registradas aún.
            </div>
            <?php endif; ?>
            
            <div class="action-buttons">
                <a href="citas.php" class="btn btn-primary">📅 Ver Todas las Citas</a>
                <a href="trabajos.php" class="btn btn-success">🔧 Gestionar Trabajos</a>
            </div>
        </div>
    </div>
</body>
</html>