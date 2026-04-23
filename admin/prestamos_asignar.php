<?php
session_start();
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Verificar sesión y rol
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Obtener usuarios
$usuarios = $conn->query("SELECT id, usuario, nombre, rol FROM administradores WHERE activo = 1 ORDER BY nombre");

// Obtener solicitudes pendientes
$solicitudes = $conn->query("SELECT s.*, DATE_FORMAT(s.fecha_solicitud, '%d/%m/%Y %H:%i') as fecha 
    FROM solicitudes s 
    WHERE s.estado = 'pendiente' 
    ORDER BY s.id DESC");

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario_id = (int)$_POST['usuario_id'];
    $solicitud_id = (int)$_POST['solicitud_id'];
    $fecha_entrega = $conn->real_escape_string($_POST['fecha_entrega']);
    $hora_entrega = $conn->real_escape_string($_POST['hora_entrega']);
    $fecha_devolucion = $conn->real_escape_string($_POST['fecha_devolucion']);
    $hora_devolucion = $conn->real_escape_string($_POST['hora_devolucion']);
    
    // Actualizar solicitud
    $sql = "UPDATE solicitudes SET 
            usuario_id = $usuario_id,
            fecha_prestamo = '$fecha_entrega',
            hora_entrega = '$hora_entrega',
            fecha_devolucion = '$fecha_devolucion',
            hora_devolucion = '$hora_devolucion',
            estado = 'prestado'
            WHERE id = $solicitud_id";
    
    if ($conn->query($sql)) {
        // Obtener nombre del usuario
        $user = $conn->query("SELECT nombre FROM administradores WHERE id = $usuario_id")->fetch_assoc();
        $mensaje = "<div style='color:green; background:#d4edda; padding:10px; border-radius:5px;'>✅ Préstamo asignado a " . $user['nombre'] . "</div>";
    } else {
        $mensaje = "<div style='color:red; background:#f8d7da; padding:10px; border-radius:5px;'>❌ Error: " . $conn->error . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignar Préstamo</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #e0e0e0; font-family: Arial, sans-serif; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .header { background: #1e3c72; color: white; padding: 20px; }
        .header h1 { font-size: 22px; }
        .nav { background: #f8f9fa; padding: 12px 20px; border-bottom: 1px solid #ddd; display: flex; gap: 15px; }
        .nav a { color: #1e3c72; text-decoration: none; }
        .content { padding: 30px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 8px; color: #333; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 14px; }
        .btn { background: #28a745; color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; width: 100%; }
        .btn:hover { background: #218838; }
        .info-solicitud { background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px; border-left: 4px solid #1e3c72; }
        .footer { padding: 20px; text-align: center; border-top: 1px solid #ddd; background: #f8f9fa; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>📦 Asignar Préstamo</h1>
    </div>
    
    <div class="nav">
        <a href="index.php">🏠 Dashboard</a>
        <a href="usuarios.php">👥 Usuarios</a>
        <a href="mis_prestamos.php">📋 Mis Préstamos</a>
        <a href="logout.php">🚪 Cerrar Sesión</a>
    </div>
    
    <div class="content">
        <?php echo $mensaje; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>👤 Seleccionar Usuario</label>
                <select name="usuario_id" required>
                    <option value="">-- Seleccionar usuario --</option>
                    <?php while($user = $usuarios->fetch_assoc()): ?>
                    <option value="<?php echo $user['id']; ?>">
                        <?php echo htmlspecialchars($user['nombre']); ?> (<?php echo $user['usuario']; ?>)
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>📋 Seleccionar Solicitud</label>
                <select name="solicitud_id" required>
                    <option value="">-- Seleccionar solicitud --</option>
                    <?php while($sol = $solicitudes->fetch_assoc()): 
                        $equipos = [];
                        if($sol['hdmi'] > 0) $equipos[] = "HDMI:{$sol['hdmi']}";
                        if($sol['vga'] > 0) $equipos[] = "VGA:{$sol['vga']}";
                        if($sol['control'] > 0) $equipos[] = "CTRL:{$sol['control']}";
                        $equipos_texto = implode(', ', $equipos);
                    ?>
                    <option value="<?php echo $sol['id']; ?>">
                        #<?php echo $sol['id']; ?> - <?php echo htmlspecialchars($sol['nombre_completo']); ?> - <?php echo $equipos_texto; ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="info-solicitud">
                <strong>📅 Fechas de Préstamo</strong><br>
                <small>Define las fechas de entrega y devolución</small>
            </div>
            
            <div class="form-group">
                <label>📅 Fecha de Entrega</label>
                <input type="date" name="fecha_entrega" required value="<?php echo date('Y-m-d'); ?>">
            </div>
            
            <div class="form-group">
                <label>⏰ Hora de Entrega</label>
                <input type="time" name="hora_entrega" required value="<?php echo date('H:i'); ?>">
            </div>
            
            <div class="form-group">
                <label>📅 Fecha de Devolución</label>
                <input type="date" name="fecha_devolucion" required value="<?php echo date('Y-m-d', strtotime('+7 days')); ?>">
            </div>
            
            <div class="form-group">
                <label>⏰ Hora de Devolución</label>
                <input type="time" name="hora_devolucion" required value="12:00">
            </div>
            
            <button type="submit" class="btn">✅ Asignar Préstamo</button>
        </form>
    </div>
    
    <div class="footer">
        <small>Sistema de Préstamo de Equipos - Facultad de Ciencias</small>
    </div>
</div>
</body>
</html>
<?php $conn->close(); ?>