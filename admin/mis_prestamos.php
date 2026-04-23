<?php
session_start();
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");



if ($conn->connect_error) die("Error de conexión");
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}


$usuario_nombre = $_SESSION['admin_nombre'];

// Obtener SOLO los préstamos que este admin ha entregado
$solicitudes = $conn->query("
    SELECT s.*, p.fecha_entrega, p.admin_entregador
    FROM solicitudes s
    LEFT JOIN prestamos_registrados p ON s.id = p.solicitud_id
    WHERE s.eliminado != 1
    ORDER BY s.id DESC
");

if(!$solicitudes){
    die("Error en consulta: " . $conn->error);
}
$total_entregados = $solicitudes->num_rows;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Préstamos | Facultad de Ciencias</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Inter',sans-serif;background:#f0f2f5;}
        .admin-container{display:flex;min-height:100vh;}
        
        /* Sidebar */
        .sidebar{width:280px;background:linear-gradient(180deg,#1e3c72,#2a5298);color:white;position:fixed;left:0;top:0;height:100vh;overflow-y:auto;}
        .sidebar-header{padding:25px;text-align:center;border-bottom:1px solid rgba(255,255,255,0.1);}
        .sidebar-header h3{font-size:18px;margin-top:10px;}
        .sidebar-menu{padding:20px 0;}
        .menu-item{display:flex;align-items:center;gap:12px;padding:12px 25px;color:rgba(255,255,255,0.8);text-decoration:none;transition:0.3s;}
        .menu-item i{width:24px;}
        .menu-item:hover,.menu-item.active{background:rgba(255,255,255,0.15);color:white;}
        .menu-divider{height:1px;background:rgba(255,255,255,0.1);margin:15px 25px;}
        
        /* Main Content */
        .main-content{flex:1;margin-left:280px;padding:25px;}
        .top-bar{background:white;border-radius:16px;padding:15px 25px;margin-bottom:25px;display:flex;justify-content:space-between;align-items:center;}
        .top-bar h1{font-size:24px;color:#1e3c72;}
        .logout-btn{background:#dc3545;color:white;padding:8px 20px;border-radius:8px;text-decoration:none;font-size:13px;}
        
        /* Stats */
        .stats-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:20px;margin-bottom:30px;}
        .stat-card{background:white;padding:20px;border-radius:16px;}
        .stat-card h3{font-size:13px;color:#666;margin-bottom:10px;}
        .stat-card .number{font-size:28px;font-weight:700;color:#1e3c72;}
        
        /* Solicitudes */
        .solicitudes-section{background:white;border-radius:20px;padding:25px;margin-bottom:30px;}
        .section-header{display:flex;justify-content:space-between;margin-bottom:20px;padding-bottom:15px;border-bottom:2px solid #f0f0f0;}
        .section-header h2{font-size:18px;color:#1e3c72;}
        .solicitudes-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(350px,1fr));gap:20px;}
        .solicitud-card{background:#f8f9fa;border-radius:12px;padding:15px;border-left:4px solid #28a745;}
        .card-header{display:flex;justify-content:space-between;margin-bottom:10px;}
        .card-header strong{color:#1e3c72;}
        .fecha{font-size:11px;color:#999;}
        .card-body p{font-size:12px;margin:5px 0;display:flex;align-items:center;gap:8px;}
        .card-body i{width:16px;color:#1e3c72;}
        .equipos{background:white;padding:8px;border-radius:8px;margin:10px 0;display:flex;flex-wrap:wrap;gap:5px;}
        .equipos span{background:#1e3c72;color:white;padding:3px 8px;border-radius:12px;font-size:10px;}
        .estado{display:inline-block;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:600;background:#28a745;color:white;}
        .entregado-por{background:#e8f0fe;padding:4px 8px;border-radius:12px;font-size:11px;margin-top:8px;display:inline-block;}
        
        @media(max-width:900px){.sidebar{width:80px;}.sidebar-header h3,.menu-item span{display:none;}.main-content{margin-left:80px;}}
    </style>
</head>
<body>
<div class="admin-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-university fa-2x"></i>
            <h3>Facultad de Ciencias de la conducta</h3>
        </div>
        <div class="sidebar-menu">
            <a href="index.php" class="menu-item"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
            <a href="usuarios.php" class="menu-item"><i class="fas fa-user-plus"></i><span>Dar de Alta Usuarios</span></a>
            <a href="mis_prestamos.php" class="menu-item active"><i class="fas fa-boxes"></i><span>Mis Préstamos</span></a>
            <a href="insumos_prestados.php" class="menu-item"><i class="fas fa-clipboard-list"></i><span>Insumos Prestados</span></a>
            <a href="../listar_solicitudes.php" class="menu-item"><i class="fas fa-file-alt"></i><span>Todas Solicitudes</span></a>
            <div class="menu-divider"></div>
            <a href="../index.php" class="menu-item"><i class="fas fa-plus-circle"></i><span>Nueva Solicitud</span></a>
            <a href="logout.php" class="menu-item"><i class="fas fa-sign-out-alt"></i><span>Cerrar Sesión</span></a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <h1><i class="fas fa-boxes"></i> Mis Préstamos</h1>
            <div class="user-info">
                <span><i class="fas fa-user-shield"></i> <?php echo htmlspecialchars($usuario_nombre); ?></span>
                <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Salir</a>
            </div>
        </div>
<div class="form-group">
    <label>Nombre completo del alumno:</label>
    <input type="text" name="nombre_alumno" required>
</div>


        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card"><h3>Total Entregados</h3><div class="number"><?php echo $total_entregados; ?></div></div>
            <div class="stat-card"><h3>Administrador</h3><div class="number"><?php echo htmlspecialchars($usuario_nombre); ?></div></div>
        </div>

        <!-- Lista de Préstamos que entregó -->
        <div class="solicitudes-section">
            <div class="section-header">
                <h2><i class="fas fa-history"></i> Equipos que has entregado</h2>
            </div>
            <div class="solicitudes-grid">
                <?php if($solicitudes->num_rows == 0): ?>
                    <p style="grid-column:1/-1;text-align:center;padding:40px;">No has entregado ningún préstamo aún</p>
                <?php else: 
                    while($row = $solicitudes->fetch_assoc()):
                        $equipos = [];
                        if($row['hdmi']) $equipos[]="HDMI"; if($row['vga']) $equipos[]="VGA";
                        if($row['control']) $equipos[]="CONTROL"; if($row['mimio']) $equipos[]="MIMIO";
                        if($row['bocinas']) $equipos[]="BOCINAS"; if($row['extension']) $equipos[]="EXTENSIÓN";
                        if($row['canon']) $equipos[]="CAÑÓN";
                        if($row['otro_equipo']) $equipos[]=$row['otro_equipo'].($row['otro_cantidad']>0?" x{$row['otro_cantidad']}":"");
                ?>
                <div class="solicitud-card">
                    <div class="card-header">
                        <strong><?php echo htmlspecialchars($row['nombre_completo']); ?></strong>
                        <span class="fecha"><?php echo date('d/m/Y H:i', strtotime($row['fecha_entrega'])); ?></span>
                    </div>
                    <div class="card-body">
                        <p><i class="fas fa-id-card"></i> <?php echo $row['no_cuenta']; ?></p>
                        <p><i class="fas fa-door-open"></i> Aula: <?php echo $row['aula']; ?></p>
                        <p><i class="fas fa-phone"></i> <?php echo $row['telefono']; ?></p>
                        <p><i class="fas fa-book"></i> <?php echo htmlspecialchars($row['unidad_aprendizaje']); ?></p>
                        <p><i class="fas fa-chalkboard-teacher"></i> <?php echo htmlspecialchars($row['profesor']); ?></p>
                        <p><i class="fas fa-graduation-cap"></i> <?php echo htmlspecialchars($row['carrera']); ?></p>
                        <div class="equipos">
                            <?php foreach($equipos as $e): ?>
                                <span><?php echo $e; ?></span>
                            <?php endforeach; ?>
                        </div>
                        <p><span class="estado">ENTREGADO</span></p>
                        <span class="entregado-por"><i class="fas fa-user-check"></i> Entregado por: <?php echo htmlspecialchars($row['admin_entregador']); ?></span>
                    </div>
                </div>
                <?php endwhile; endif; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>