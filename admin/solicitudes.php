<?php
error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
session_start();
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

// Verificar si es admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$admin_nombre = $_SESSION['admin_nombre'];
$admin_id = $_SESSION['admin_id'];

// Procesar acciones del admin
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    
    if ($action == 'pendiente') {
        $conn->query("UPDATE solicitudes SET estado = 'pendiente' WHERE id = $id");
    } 
    elseif ($action == 'aprobar') {
        $conn->query("UPDATE solicitudes SET estado = 'aprobado', admin_aprobo = '$admin_nombre', fecha_aprobacion = NOW() WHERE id = $id");
    } 
    elseif ($action == 'entregado') {
        $conn->query("UPDATE solicitudes SET estado = 'entregado' WHERE id = $id");
    } 
    elseif ($action == 'eliminar') {
        $conn->query("UPDATE solicitudes SET eliminado = 1 WHERE id = $id");
    }
    header('Location: solicitudes.php');
    exit();
}

$filtro_estado = $_GET['estado'] ?? 'todos';

if($filtro_estado === 'eliminado') {
    $where = "eliminado = 1";
} elseif($filtro_estado === 'todos') {
    $where = "eliminado != 1";
} else {
    $where = "eliminado != 1 AND estado = '$filtro_estado'";
}

// Obtener solicitudes
$solicitudes = $conn->query("SELECT * FROM solicitudes WHERE $where ORDER BY id DESC");

// Contar por estado
$total_solicitudes = $conn->query("SELECT COUNT(*) as total FROM solicitudes WHERE eliminado != 1")->fetch_assoc()['total'];
$total_pendientes = $conn->query("SELECT COUNT(*) as total FROM solicitudes WHERE estado='pendiente' AND eliminado != 1")->fetch_assoc()['total'];
$total_aprobados = $conn->query("SELECT COUNT(*) as total FROM solicitudes WHERE estado='aprobado' AND eliminado != 1")->fetch_assoc()['total'];
$total_entregados = $conn->query("SELECT COUNT(*) as total FROM solicitudes WHERE estado='entregado' AND eliminado != 1")->fetch_assoc()['total'];
$total_aceptados = $conn->query("SELECT COUNT(*) as total FROM solicitudes WHERE estado='aceptado' AND eliminado != 1")->fetch_assoc()['total'];
$total_eliminados = $conn->query("SELECT COUNT(*) as total FROM solicitudes WHERE eliminado = 1")->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestión de Solicitudes - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Segoe UI',Arial,sans-serif;background:#f0f2f5;}
        
        .sidebar{width:280px;background:linear-gradient(180deg,#1e3c72,#2a5298);color:white;position:fixed;height:100%;padding:20px;}
        .sidebar h3{margin-bottom:30px;text-align:center;}
        .sidebar p{margin-bottom:20px;}
        .sidebar a{display:block;color:white;padding:12px;text-decoration:none;margin:5px 0;border-radius:8px;}
        .sidebar a:hover{background:#2a5298;}
        
        .main-content{margin-left:280px;padding:25px;}
        .header{background:white;border-radius:12px;padding:20px;margin-bottom:25px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 5px rgba(0,0,0,0.1);}
        .header h1{color:#1e3c72;font-size:24px;}
        .logout-btn{background:#dc3545;color:white;padding:8px 20px;border-radius:8px;text-decoration:none;}
        
        .stats{display:flex;gap:20px;margin-bottom:25px;flex-wrap:wrap;}
        .stat-card{background:white;border-radius:12px;padding:20px;flex:1;min-width:200px;text-align:center;box-shadow:0 2px 5px rgba(0,0,0,0.1);}
        .stat-card .numero{font-size:32px;font-weight:bold;color:#1e3c72;}
        .stat-card h3{font-size:16px;color:#666;margin-bottom:10px;}
        
        .filtros{background:white;border-radius:12px;padding:15px;margin-bottom:25px;box-shadow:0 2px 5px rgba(0,0,0,0.1);}
        .filtros a{display:inline-block;padding:8px 15px;margin-right:10px;border-radius:8px;text-decoration:none;font-weight:600;}
        .filtros a.active{background:#1e3c72;color:white;}
        .filtros a{background:#e0e0e0;color:#333;}
        
        .solicitudes-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(500px,1fr));gap:20px;}
        .solicitud-card{background:white;border-radius:12px;padding:20px;box-shadow:0 2px 5px rgba(0,0,0,0.1);border-left:4px solid #ffc107;}
        .card-header{display:flex;justify-content:space-between;margin-bottom:15px;padding-bottom:10px;border-bottom:1px solid #eee;}
        .card-header strong{color:#1e3c72;font-size:16px;}
        .fecha{color:#999;font-size:12px;}
        .card-body p{margin:8px 0;display:flex;align-items:center;gap:10px;}
        .card-body i{width:20px;color:#1e3c72;}
        .badge{display:inline-block;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:bold;}
        .badge-pendiente{background:#ffc107;color:#333;}
        .badge-aprobado{background:#28a745;color:white;}
        .badge-entregado{background:#17a2b8;color:white;}
        .badge-aceptado{background:#6c63ff;color:white;}
        
        .form-asignar{background:#fff3cd;padding:20px;border-radius:10px;margin-top:20px;border-left:4px solid #ff9800;}
        .form-asignar-header{background:#ff9800;color:white;padding:12px;border-radius:5px;margin-bottom:15px;font-weight:bold;}
        .form-row{margin-bottom:15px;}
        .form-row label{display:block;font-weight:600;margin-bottom:8px;color:#333;}
        .form-row select, .form-row input{width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;font-size:14px;}
        .btn-asignar{background:#28a745;color:white;padding:12px;border:none;border-radius:6px;width:100%;cursor:pointer;font-weight:bold;margin-top:10px;}
        .btn-asignar:hover{background:#218838;}
        
        .equipos-solicitados{background:#f8f9fa;padding:12px;border-radius:8px;margin:10px 0;}
        .equipo-item{display:inline-block;background:#1e3c72;color:white;padding:6px 12px;border-radius:12px;margin:3px;font-size:12px;}
        
        @media(max-width:768px){
            .sidebar{width:100%;position:relative;height:auto;}
            .main-content{margin-left:0;}
            .solicitudes-grid{grid-template-columns:1fr;}
            .stats{flex-direction:column;}
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3><i class="fas fa-university"></i> Facultad de Ciencias de la Conducta</h3>
        <p>Admin: <strong><?php echo htmlspecialchars($admin_nombre); ?></strong></p>
        <hr style="margin:15px 0;border-color:#2a5298;">
       
    </div>

    <div class="main-content">
        <div class="header">
            <h1><i class="fas fa-clipboard-list"></i> Gestión de Solicitudes</h1>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Salir</a>
        </div>
        <div class="stats">
            <div class="stat-card">
                <h3>Total Solicitudes</h3>
                <div class="numero"><?php echo $total_solicitudes; ?></div>
            </div>
            <div class="stat-card">
                <h3>⏳ Pendientes</h3>
                <div class="numero" style="color:#ffc107;"><?php echo $total_pendientes; ?></div>
            </div>
            <div class="stat-card">
                <h3>✅ Aprobadas</h3>
                <div class="numero" style="color:#28a745;"><?php echo $total_aprobados; ?></div>
            </div>
            <div class="stat-card">
                <h3>🗑️ Eliminadas</h3>
                <div class="numero" style="color:#dc3545;"><?php echo $total_eliminados; ?></div>
            </div>
        </div>

        <div class="filtros">
            <strong><i class="fas fa-filter"></i> Filtrar por estado:</strong><br><br>
            <a href="?estado=todos" class="<?php echo $filtro_estado == 'todos' ? 'active' : ''; ?>">Todas (<?php echo $total_solicitudes; ?>)</a>
            <a href="?estado=pendiente" class="<?php echo $filtro_estado == 'pendiente' ? 'active' : ''; ?>">Pendientes (<?php echo $total_pendientes; ?>)</a>
            <a href="?estado=aprobado" class="<?php echo $filtro_estado == 'aprobado' ? 'active' : ''; ?>">Aprobadas (<?php echo $total_aprobados; ?>)</a>
            <a href="?estado=eliminado" class="<?php echo $filtro_estado == 'eliminado' ? 'active' : ''; ?>">Eliminadas (<?php echo $total_eliminados; ?>)</a>
        </div>

        <div class="solicitudes-grid">
            <?php while($row = $solicitudes->fetch_assoc()):
                
                // Equipos solicitados
               $equipos = [];

if($row['hdmi'] == 1) $equipos[] = "HDMI";
if($row['vga'] == 1) $equipos[] = "VGA";
if($row['control'] == 1) $equipos[] = "CONTROL";
if($row['mimio'] == 1) $equipos[] = "MIMIO";
if($row['bocinas'] == 1) $equipos[] = "BOCINAS";
if($row['extension'] == 1) $equipos[] = "EXTENSIÓN";
if($row['canon'] == 1) $equipos[] = "CAÑÓN";

if(!empty($row['otro_texto'])) {
    $equipos[] = $row['otro_texto'];
}
                
                $tiene_asignados = ($row['numero_hdmi'] || $row['numero_vga'] || $row['numero_control'] || $row['numero_mimio'] || $row['numero_bocinas'] || $row['numero_extension'] || $row['numero_canon']);
                $card_class = ($row['estado'] == 'aprobado') ? 'aprobada' : '';
            ?>
            <div class="solicitud-card">
                <div class="card-header">
                    <strong>Solicitud #<?php echo $row['id']; ?></strong>
                    <span class="fecha"><?php echo date('d/m/Y H:i', strtotime($row['fecha_solicitud'])); ?></span>
                </div>
                
                <div class="card-body">
                    <p><i class="fas fa-user"></i> <strong>Solicitante:</strong> <?php echo htmlspecialchars($row['nombre_completo']); ?></p>
                    <p><i class="fas fa-id-card"></i> <strong>Cuenta:</strong> <?php echo $row['no_cuenta']; ?></p>
                    <p><i class="fas fa-door-open"></i> <strong>Aula:</strong> <?php echo $row['aula']; ?></p>
                    <p><i class="fas fa-chalkboard-teacher"></i> <strong>Profesor:</strong> <?php echo $row['profesor']; ?></p>
                    <p><i class="fas fa-book"></i> <strong>Materia:</strong> <?php echo $row['unidad_aprendizaje']; ?></p>
                    <p><i class="fas fa-phone"></i> <strong>Teléfono:</strong> <?php echo htmlspecialchars($row['telefono'] ?? '-'); ?></p>
                    <p><i class="fas fa-graduation-cap"></i> <strong>Carrera:</strong> <?php echo htmlspecialchars($row['carrera'] ?? '-'); ?></p>
                    
                    <div class="equipos-solicitados">
                        <strong>Equipos:</strong><br>
                        <?php if(empty($equipos)): ?>
                            <span class="equipo-item">No se solicitaron equipos</span>
                        <?php else: ?>
                            <?php foreach($equipos as $e){ echo "<span class='equipo-item'>$e</span>"; } ?>
                        <?php endif; ?>
                    </div>
                    
                    <?php if($row['admin_aprobo']): ?>
                        <p><strong>Encargado:</strong> <?php echo htmlspecialchars($row['admin_aprobo']); ?></p>
                    <?php endif; ?>
                    
                    <?php if($row['fecha_aprobacion']): ?>
                        <p><strong>Fecha de registro:</strong> <?php echo date('d/m/Y H:i', strtotime($row['fecha_aprobacion'])); ?></p>
                    <?php endif; ?>
                    
                    <?php if($tiene_asignados): ?>
                        <div style="background:#e8f0fe;padding:12px;border-radius:8px;margin:10px 0;border-left:4px solid #0ce15a;">
                            <strong><i class="fas fa-check-circle" style="color:#4caf50;"></i> Equipos Asignados:</strong><br>
                            <?php if($row['numero_hdmi']): ?><small>📺 HDMI: <span style="color:#4caf50;font-weight:bold;"><?php echo $row['numero_hdmi']; ?></span></small><br><?php endif; ?>
                            <?php if($row['numero_vga']): ?><small>🖥️ VGA: <span style="color:#4caf50;font-weight:bold;"><?php echo $row['numero_vga']; ?></span></small><br><?php endif; ?>
                            <?php if($row['numero_control']): ?><small>🎮 CONTROL: <span style="color:#4caf50;font-weight:bold;"><?php echo $row['numero_control']; ?></span></small><br><?php endif; ?>
                            <?php if($row['numero_mimio']): ?><small>📝 MIMIO: <span style="color:#4caf50;font-weight:bold;"><?php echo $row['numero_mimio']; ?></span></small><br><?php endif; ?>
                            <?php if($row['numero_bocinas']): ?><small>🔊 BOCINAS: <span style="color:#4caf50;font-weight:bold;"><?php echo $row['numero_bocinas']; ?></span></small><br><?php endif; ?>
                            <?php if($row['numero_extension']): ?><small>🔌 EXTENSIÓN: <span style="color:#4caf50;font-weight:bold;"><?php echo $row['numero_extension']; ?></span></small><br><?php endif; ?>
                            <?php if($row['numero_canon']): ?><small>📽️ CAÑÓN: <span style="color:#4caf50;font-weight:bold;"><?php echo $row['numero_canon']; ?></span></small><br><?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <p><span class="badge badge-<?php echo $row['estado']; ?>"><?php echo strtoupper($row['estado']); ?></span></p>
                </div>
                
                <div style="display:flex;gap:10px;margin-top:15px;flex-wrap:wrap;">
                    <a href="?action=eliminar&id=<?php echo $row['id']; ?>" style="background:#dc3545;color:white;padding:8px 15px;border-radius:6px;text-decoration:none;font-weight:bold;" onclick="return confirm('¿Eliminar esta solicitud?')">🗑️ Eliminar</a>
                </div>
                
                <?php if($row['admin_aprobo'] || $row['fecha_entrega']): ?>
                    <div style="background:#fff; padding:15px; border-radius:10px; margin-top:20px; border-left:4px solid #1ed211;">
                        <?php if($row['admin_aprobo']): ?>
                        <?php endif; ?>
                        <?php if($row['fecha_entrega'] && $row['fecha_entrega'] != '0000-00-00'): ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>
