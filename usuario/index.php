<?php

error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);

session_start();
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

// Verificar base de datos actual
$db_selected = $conn->select_db("prestamos_facultad");
echo "<!-- Base de datos: " . $conn->error . " -->";

// Verificar columnas
$cols = $conn->query("SHOW COLUMNS FROM solicitudes");
echo "<!-- Columnas: ";
while($c = $cols->fetch_assoc()) {
    echo $c['Field'] . ", ";
}
echo " -->";
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

$cuenta = $_SESSION['usuario_cuenta'];
$nombre = $_SESSION['usuario_nombre'];

// Procesar acciones del usuario
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    
    if ($action == 'pendiente') {
        $conn->query("UPDATE solicitudes SET estado = 'pendiente' WHERE id = $id");
    } 
    elseif ($action == 'aprobar') {
        $conn->query("UPDATE solicitudes SET estado = 'aprobado' WHERE id = $id");
    } 
    elseif ($action == 'entregado') {
        $conn->query("UPDATE solicitudes SET estado = 'entregado' WHERE id = $id");
    } 
    elseif ($action == 'eliminar') {
        $conn->query("UPDATE solicitudes SET eliminado = 1 WHERE id = $id");
    }
    header('Location: index.php');
    exit();
}


// Verificar base de datos actual
$conn->select_db("prestamos_facultad");
echo "<!-- Base de datos actual: " . $conn->error . " -->";

// Procesar asignación de múltiples insumos (USUARIO)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['asignar_insumos'])) {
    $id = (int)$_POST['solicitud_id'];
    $nombre_encargado = $_SESSION['usuario_nombre'] ?? $_SESSION['admin_nombre'] ?? '';
    if (!$nombre_encargado) {
        $nombre_encargado = trim($_POST['encargado_nombre'] ?? 'No especificado');
    }
    if ($nombre_encargado === '') {
        $nombre_encargado = 'No especificado';
    }
    $encargado_nombre = $conn->real_escape_string($nombre_encargado);
    $fecha_entrega = $conn->real_escape_string($_POST['fecha_entrega'] ?? date('Y-m-d'));
    
    $updates = [];
    
    // Agregar nombre del encargado y fecha de aprobación
    $updates[] = "`admin_aprobo` = '$encargado_nombre'";
    $updates[] = "`fecha_aprobacion` = NOW()";
    $updates[] = "`fecha_entrega` = '$fecha_entrega'";
    
    // ✅ Usar backticks y nombres EXACTOS
    if(isset($_POST['numero_hdmi']) && ($_POST['numero_hdmi'] ?? '') != '') {
        $num = $conn->real_escape_string($_POST['numero_hdmi']);
        $updates[] = "`numero_hdmi` = '$num'";
        $conn->query("UPDATE insumos SET estado = 'asignado' WHERE numero_inventario = '$num'");
    }
    
    if(isset($_POST['numero_vga']) && ($_POST['numero_vga'] ?? '') != '') {
        $num = $conn->real_escape_string($_POST['numero_vga']);
        $updates[] = "`numero_vga` = '$num'";
        $conn->query("UPDATE insumos SET estado = 'asignado' WHERE numero_inventario = '$num'");
    }
    
    if(isset($_POST['numero_control']) && ($_POST['numero_control'] ?? '') != '') {
        $num = $conn->real_escape_string($_POST['numero_control']);
        $updates[] = "`numero_control` = '$num'";
        $conn->query("UPDATE insumos SET estado = 'asignado' WHERE numero_inventario = '$num'");
    }
    
    if(isset($_POST['numero_mimio']) && ($_POST['numero_mimio'] ?? '') != '') {
        $num = $conn->real_escape_string($_POST['numero_mimio']);
        $updates[] = "`numero_mimio` = '$num'";
        $conn->query("UPDATE insumos SET estado = 'asignado' WHERE numero_inventario = '$num'");
    }
    
    if(isset($_POST['numero_bocinas']) && ($_POST['numero_bocinas'] ?? '') != '') {
        $num = $conn->real_escape_string($_POST['numero_bocinas']);
        $updates[] = "`numero_bocinas` = '$num'";
        $conn->query("UPDATE insumos SET estado = 'asignado' WHERE numero_inventario = '$num'");
    }
    
    if(isset($_POST['numero_extension']) && ($_POST['numero_extension'] ?? '') != '') {
        $num = $conn->real_escape_string($_POST['numero_extension']);
        $updates[] = "`numero_extension` = '$num'";
        $conn->query("UPDATE insumos SET estado = 'asignado' WHERE numero_inventario = '$num'");
    }
    
    if(isset($_POST['numero_canon']) && ($_POST['numero_canon'] ?? '') != '') {
        $num = $conn->real_escape_string($_POST['numero_canon']);
        $updates[] = "`numero_canon` = '$num'";
        $conn->query("UPDATE insumos SET estado = 'asignado' WHERE numero_inventario = '$num'");
    }
    
    if(count($updates) > 0) {
        $fecha = $conn->real_escape_string($_POST['fecha_entrega'] ?? date('Y-m-d'));
        $updates[] = "`fecha_entrega` = '$fecha'";
        
        $sql = "UPDATE `solicitudes` SET " . implode(", ", $updates) . " WHERE `id` = $id";
        
        // Debug: Ver la consulta exacta
        // echo "<!-- SQL: $sql -->";
        
        if($conn->query($sql)) {
            echo "<script>alert('✅ Insumos y datos de encargado asignados correctamente'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('❌ Error en BD: " . $conn->error . "');</script>";
        }
    }
}
// Obtener todas las solicitudes
$solicitudes = $conn->query("SELECT * FROM solicitudes WHERE eliminado != 1 ORDER BY id DESC");
if (!$solicitudes) {
    die("Error en la consulta: " . $conn->error);
}
function getInsumosDisponibles($conn, $tipo) {
    $tipo = $conn->real_escape_string($tipo);
    return $conn->query("SELECT numero_inventario FROM insumos WHERE UPPER(tipo) = UPPER('$tipo') AND estado = 'disponible' ORDER BY numero_inventario");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mis Préstamos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Segoe UI',Arial,sans-serif;background:#f0f2f5;}
        
        .sidebar{width:280px;background:linear-gradient(180deg,#1e3c72,#2a5298);color:white;position:fixed;height:100%;padding:20px;}
        .sidebar h3{margin-bottom:30px;text-align:center;}
        .brand-header{display:flex;flex-direction:column;align-items:center;gap:10px;margin-bottom:20px;}
        .brand-logo{max-width:120px;height:auto;border-radius:12px;background:white;padding:8px;}
        .brand-title{font-size:18px;font-weight:bold;}
        .sidebar p{margin-bottom:20px;}
        .sidebar a{display:block;color:white;padding:12px;text-decoration:none;margin:5px 0;border-radius:8px;}
        .sidebar a:hover{background:#2a5298;}
        
        .main-content{margin-left:280px;padding:25px;}
        .header{background:white;border-radius:12px;padding:20px;margin-bottom:25px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 5px rgba(0,0,0,0.1);}
        .header h1{color:#1e3c72;font-size:24px;}
        .logout-btn{background:#dc3545;color:white;padding:8px 20px;border-radius:8px;text-decoration:none;}
        
        .stats{display:flex;gap:20px;margin-bottom:25px;}
        .stat-card{background:white;border-radius:12px;padding:20px;flex:1;text-align:center;box-shadow:0 2px 5px rgba(0,0,0,0.1);}
        .stat-card .numero{font-size:28px;font-weight:bold;color:#1e3c72;}
        
        .solicitudes-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(420px,1fr));gap:20px;}
        .solicitud-card{background:white;border-radius:12px;padding:20px;box-shadow:0 2px 5px rgba(0,0,0,0.1);border-left:4px solid #ffc107;}
        .solicitud-card.aprobada{border-left-color:#28a745;}
        .card-header{display:flex;justify-content:space-between;margin-bottom:15px;padding-bottom:10px;border-bottom:1px solid #eee;}
        .card-header strong{color:#1e3c72;font-size:16px;}
        .fecha{color:#999;font-size:12px;}
        .card-body p{margin:8px 0;display:flex;align-items:center;gap:10px;}
        .card-body i{width:20px;color:#1e3c72;}
        .equipos{background:#f8f9fa;padding:10px;border-radius:8px;margin:10px 0;}
        .equipos span{background:#1e3c72;color:white;padding:4px 12px;border-radius:20px;font-size:12px;display:inline-block;margin:3px;}
        .badge{display:inline-block;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:bold;}
        .badge-pendiente{background:#ffc107;color:#333;}
        .badge-aprobado{background:#28a745;color:white;}
        
        .insumos-asignados{background:#e8f0fe;padding:10px;border-radius:8px;margin:10px 0;}
        .insumo-item{display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid #cde;}
        .insumo-nombre{font-weight:bold;color:#1e3c72;}
        .insumo-numero{color:#28a745;font-weight:bold;}
        
        .botones{display:flex;gap:10px;margin-top:15px;}
        .btn{flex:1;padding:8px;border:none;border-radius:6px;cursor:pointer;font-weight:bold;text-align:center;text-decoration:none;display:inline-block;}
        .btn-pendiente{background:#ffc107;color:#333;}
        .btn-aprobado{background:#28a745;color:white;}
        .btn-eliminar{background:#dc3545;color:white;}
        
        .btn-imprimir{background:#1e466e;color:white;border:none;padding:8px;border-radius:6px;cursor:pointer;font-weight:bold;text-align:center;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:8px;margin-top:10px;width:100%;}
        .btn-imprimir:hover{background:#0f2e48;}
        
        .form-asignar{background:#e8f0fe;padding:15px;border-radius:10px;margin-top:15px;}
        .form-row{margin-bottom:12px;}
        .form-row label{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;}
        .form-row select,.form-row input{width:200px;padding:6px;border:1px solid #ddd;border-radius:5px;}
        .btn-asignar{background:#28a745;color:white;padding:8px;border:none;border-radius:5px;width:100%;cursor:pointer;margin-top:10px;}
        .fecha-entrega-input{width:100%;padding:8px;margin:10px 0;border:1px solid #ddd;border-radius:5px;}
        
        @media(max-width:768px){.sidebar{width:100%;position:relative;height:auto;}.main-content{margin-left:0;}.stats{flex-direction:column;}}
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand-header">
            <div class="brand-title">Facultad de Ciencias de la Conducta</div>
        </div>
        <p>Usuario: <?php echo $nombre; ?></p>
        <a href="index.php"><i class="fas fa-boxes"></i> Mis Préstamos</a>
        <hr style="margin:15px 0;border-color:#2a5298;">
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h1><i class="fas fa-clipboard-list"></i> Mis Solicitudes</h1>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Salir</a>
        </div>

        <div class="stats">
            <?php
            $total = $conn->query("SELECT COUNT(*) as total FROM solicitudes WHERE eliminado != 1")->fetch_assoc()['total'];
            $pendientes = $conn->query("SELECT COUNT(*) as total FROM solicitudes WHERE estado='pendiente' AND eliminado != 1")->fetch_assoc()['total'];
            $aprobados = $conn->query("SELECT COUNT(*) as total FROM solicitudes WHERE estado='aprobado' AND eliminado != 1")->fetch_assoc()['total'];
            ?>
            <div class="stat-card"><h3>Total Solicitudes</h3><div class="numero"><?php echo $total; ?></div></div>
            <div class="stat-card"><h3>Pendientes</h3><div class="numero"><?php echo $pendientes; ?></div></div>
            <div class="stat-card"><h3>Aprobadas</h3><div class="numero"><?php echo $aprobados; ?></div></div>
        </div>

        <div class="solicitudes-grid">
            <?php if ($solicitudes->num_rows == 0): ?>
                <div style="grid-column:1/-1;background:white;padding:20px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.08);text-align:center;">
                    <h2 style="color:#1e3c72;">No hay solicitudes registradas</h2>
                    <p>Envía una nueva solicitud desde el formulario para verla aquí.</p>
                </div>
            <?php endif; ?>
            <?php while($row = $solicitudes->fetch_assoc()):
                // Encontrar esta parte (donde se construye el array $equipos)
$equipos = [];
if($row['hdmi']) $equipos[]="HDMI";
if($row['vga']) $equipos[]="VGA";
if($row['control']) $equipos[]="CONTROL";
if($row['mimio']) $equipos[]="MIMIO";
if($row['bocinas']) $equipos[]="BOCINAS";
if($row['extension']) $equipos[]="EXTENSIÓN";
if($row['canon']) $equipos[]="CAÑÓN";
if($row['otro'] && !empty($row['otro_equipo'])) $equipos[]=$row['otro_equipo'];
                
                $tiene_asignados = ($row['numero_hdmi'] || $row['numero_vga'] || $row['numero_control'] || $row['numero_mimio'] || $row['numero_bocinas'] || $row['numero_extension'] || $row['numero_canon']);
                $card_class = ($row['estado'] == 'aprobado') ? 'aprobada' : '';
            ?>
            <div class="solicitud-card <?php echo $card_class; ?>">
                <div class="card-header">
                    <strong>Solicitud #<?php echo $row['id']; ?></strong>
                    <span class="fecha"><?php echo date('d/m/Y H:i', strtotime($row['fecha_solicitud'])); ?></span>
                </div>
                <div class="card-body">
                    <p><i class="fas fa-user"></i> <strong>Solicitante:</strong> <?php echo isset($row['nombre_completo']) ? htmlspecialchars($row['nombre_completo']) : 'No especificado'; ?></p>                    <p><i class="fas fa-id-card"></i> <strong>Cuenta:</strong> <?php echo htmlspecialchars($row['no_cuenta'] ?? '-'); ?></p>
                    <p><i class="fas fa-door-open"></i> <strong>Aula:</strong> <?php echo htmlspecialchars($row['aula'] ?? '-'); ?></p>
                    <p><i class="fas fa-chalkboard-teacher"></i> <strong>Profesor:</strong> <?php echo htmlspecialchars($row['profesor'] ?? '-'); ?></p>
                    <p><i class="fas fa-book"></i> <strong>Materia:</strong> <?php echo htmlspecialchars($row['unidad_aprendizaje'] ?? '-'); ?></p>
                    <hr style="border:none;border-top:1px solid #e6e6e6;margin:15px 0;" />
                    <p><i class="fas fa-user-tie"></i> <strong>Usuario:</strong> <?php echo htmlspecialchars($nombre); ?></p>
<p><i class="fas fa-box"></i> <strong>Insumos asignados:</strong><br>

<?php
$asignados = [];

if($row['hdmi']){
    $asignados[] = "HDMI: " . ($row['numero_hdmi'] ?: 'No asignado');
}

if($row['vga']){
    $asignados[] = "VGA: " . ($row['numero_vga'] ?: 'No asignado');
}

if($row['control']){
    $asignados[] = "CONTROL: " . ($row['numero_control'] ?: 'No asignado');
}

if($row['mimio']){
    $asignados[] = "MIMIO: " . ($row['numero_mimio'] ?: 'No asignado');
}

if($row['bocinas']){
    $asignados[] = "BOCINAS: " . ($row['numero_bocinas'] ?: 'No asignado');
}

if($row['extension']){
    $asignados[] = "EXTENSIÓN: " . ($row['numero_extension'] ?: 'No asignado');
}

if($row['canon']){
    $asignados[] = "CAÑÓN: " . ($row['numero_canon'] ?: 'No asignado');
}

echo !empty($asignados) ? implode('<br>', $asignados) : 'No hay insumos';
?>
</p>                    <?php if($row['fecha_entrega'] && $row['fecha_entrega'] != '0000-00-00'): ?>
                        <p><i class="fas fa-calendar-alt"></i> <strong>Fecha de Entrega:</strong> <?php echo date('d/m/Y', strtotime($row['fecha_entrega'])); ?></p>
                    <?php endif; ?>
                    <p><span class="badge badge-<?php echo $row['estado']; ?>"><?php echo strtoupper($row['estado']); ?></span></p>
                </div>
                
                <div class="botones">
                    <a href="?action=pendiente&id=<?php echo $row['id']; ?>" class="btn btn-pendiente"><i class="fas fa-clock"></i> Pendiente</a>
                    <a href="?action=aprobar&id=<?php echo $row['id']; ?>" class="btn btn-aprobado"><i class="fas fa-check"></i> Aprobado</a>
                    <a href="?action=entregado&id=<?php echo $row['id']; ?>" class="btn" style="background:#17a2b8;color:white;"><i class="fas fa-box"></i> Entregado</a>
                    <a href="?action=eliminar&id=<?php echo $row['id']; ?>" class="btn btn-eliminar" onclick="return confirm('¿Eliminar esta solicitud?')"><i class="fas fa-trash"></i> Eliminar</a>
                </div>
                
                <a href="imprimir.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn-imprimir">
                    <i class="fas fa-print"></i> Imprimir Solicitud
                </a>
                
                <?php if(!$tiene_asignados && $row['estado'] == 'pendiente'): ?>
                <form method="POST" class="form-asignar" style="background: #fff3cd; border-left-color: #ff9800;">
                    <p style="margin:0 0 10px;color:#333;"><strong>Usuario:</strong> <?php echo htmlspecialchars($nombre); ?></p>
                    <input type="hidden" name="solicitud_id" value="<?php echo $row['id']; ?>">
                    <input type="hidden" name="encargado_nombre" value="<?php echo htmlspecialchars($nombre); ?>">
                    
                    <?php if((isset($row['hdmi']) && $row['hdmi'] == 1) || (isset($row['cable_hdmi']) && $row['cable_hdmi'] == 1)): ?>
                    <div class="form-row">
                        <label>📺 Número de HDMI:
                            <select name="numero_hdmi" required>
                                <option value="">Seleccionar...</option>
                                <?php $insumos = getInsumosDisponibles($conn, 'HDMI'); while($ins = $insumos->fetch_assoc()): ?>
                                    <option value="<?php echo $ins['numero_inventario']; ?>"><?php echo $ins['numero_inventario']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </label>
                    </div>
                    <?php endif; ?>
                    
                    <?php if((isset($row['vga']) && $row['vga'] == 1) || (isset($row['cable_vga']) && $row['cable_vga'] == 1)): ?>
                    <div class="form-row">
                        <label>🖥️ Número de VGA:
                            <select name="numero_vga" required>
                                <option value="">Seleccionar...</option>
                                <?php $insumos = getInsumosDisponibles($conn, 'VGA'); while($ins = $insumos->fetch_assoc()): ?>
                                    <option value="<?php echo $ins['numero_inventario']; ?>"><?php echo $ins['numero_inventario']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </label>
                    </div>
                    <?php endif; ?>
                    
                    <?php if((isset($row['control']) && $row['control'] == 1) || (isset($row['control_canon']) && $row['control_canon'] == 1)): ?>
                    <div class="form-row">
                        <label>🎮 Número de CONTROL:
                            <select name="numero_control" required>
                                <option value="">Seleccionar...</option>
                                <?php $insumos = getInsumosDisponibles($conn, 'CONTROL'); while($ins = $insumos->fetch_assoc()): ?>
                                    <option value="<?php echo $ins['numero_inventario']; ?>"><?php echo $ins['numero_inventario']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </label>
                    </div>
                    <?php endif; ?>
                    
                    <?php if((isset($row['mimio']) && $row['mimio'] == 1) || (isset($row['convertidor_mimio']) && $row['convertidor_mimio'] == 1)): ?>
                    <div class="form-row">
                        <label>📝 Número de MIMIO:
                            <select name="numero_mimio" required>
                                <option value="">Seleccionar...</option>
                                <?php $insumos = getInsumosDisponibles($conn, 'MIMIO'); while($ins = $insumos->fetch_assoc()): ?>
                                    <option value="<?php echo $ins['numero_inventario']; ?>"><?php echo $ins['numero_inventario']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </label>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($row['bocinas'] == 1): ?>
                    <div class="form-row">
                        <label>🔊 Número de BOCINAS:
                            <select name="numero_bocinas" required>
                                <option value="">Seleccionar...</option>
                                <?php $insumos = getInsumosDisponibles($conn, 'BOCINAS'); while($ins = $insumos->fetch_assoc()): ?>
                                    <option value="<?php echo $ins['numero_inventario']; ?>"><?php echo $ins['numero_inventario']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </label>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($row['extension'] == 1): ?>
                    <div class="form-row">
                        <label>🔌 Número de EXTENSIÓN:
                            <select name="numero_extension" required>
                                <option value="">Seleccionar...</option>
                                <?php $insumos = getInsumosDisponibles($conn, 'EXTENSION'); while($ins = $insumos->fetch_assoc()): ?>
                                    <option value="<?php echo $ins['numero_inventario']; ?>"><?php echo $ins['numero_inventario']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </label>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($row['canon'] == 1): ?>
                    <div class="form-row">
                        <label>📽️ Número de CAÑÓN:
                            <select name="numero_canon" required>
                                <option value="">Seleccionar...</option>
                                <?php $insumos = getInsumosDisponibles($conn, 'CANON'); while($ins = $insumos->fetch_assoc()): ?>
                                    <option value="<?php echo $ins['numero_inventario']; ?>"><?php echo $ins['numero_inventario']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </label>
                    </div>
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <label>📅 Fecha de Entrega:</label>
                        <input type="date" name="fecha_entrega" class="fecha-entrega-input" required>
                    </div>
                    
                    <button type="submit" name="asignar_insumos" class="btn-asignar"><i class="fas fa-check-circle"></i> Asignar Equipos y Guardar</button>
                </form>
                <?php endif; ?>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>