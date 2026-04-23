<?php
session_start();
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) die("Error de conexión");
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$usuario_id = (int)$_GET['id'];
$alumno = $conn->query("SELECT * FROM usuarios WHERE id = $usuario_id")->fetch_assoc();

$solicitudes = $conn->query("
    SELECT s.*, p.admin_entregador, p.fecha_entrega 
    FROM solicitudes s
    LEFT JOIN prestamos_registrados p ON s.id = p.solicitud_id
    WHERE s.user_id = $usuario_id
    ORDER BY s.id DESC
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Préstamos de <?php echo $alumno['nombre']; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Inter',sans-serif;background:#f0f2f5;padding:30px;}
        .container{max-width:1200px;margin:0 auto;}
        .header{background:linear-gradient(135deg,#1e3c72,#2a5298);color:white;padding:25px;border-radius:20px;margin-bottom:30px;}
        .card{background:white;border-radius:16px;padding:25px;margin-bottom:20px;}
        .tabla{width:100%;border-collapse:collapse;}
        .tabla th{background:#1e3c72;color:white;padding:12px;text-align:left;}
        .tabla td{padding:12px;border-bottom:1px solid #eee;}
        .badge{display:inline-block;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:600;}
        .badge-pendiente{background:#ffc107;color:#333;}
        .badge-aprobado{background:#28a745;color:white;}
        .btn-back{background:#6c757d;color:white;padding:10px 20px;border-radius:8px;text-decoration:none;display:inline-block;}
        .equipos{display:flex;flex-wrap:wrap;gap:5px;}
        .equipo-tag{background:#1e3c72;color:white;padding:3px 8px;border-radius:12px;font-size:10px;}
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1><i class="fas fa-user-graduate"></i> <?php echo htmlspecialchars($alumno['nombre']); ?></h1>
        <p>Cuenta: <?php echo $alumno['no_cuenta']; ?> | Carrera: <?php echo $alumno['carrera']; ?></p>
    </div>

    <div class="card">
        <h2 style="color:#1e3c72;margin-bottom:20px;">📋 Historial de Solicitudes</h2>
        <table class="tabla">
            <thead><tr><th>ID</th><th>Fecha</th><th>Equipos</th><th>Materia</th><th>Profesor</th><th>Estado</th><th>Aprobado por</th><th>Entregado por</th></tr></thead>
            <tbody>
                <?php while($row = $solicitudes->fetch_assoc()):
                    $equipos = [];
                    if($row['hdmi']) $equipos[]="HDMI"; if($row['vga']) $equipos[]="VGA";
                    if($row['control']) $equipos[]="CONTROL"; if($row['mimio']) $equipos[]="MIMIO";
                    if($row['bocinas']) $equipos[]="BOCINAS"; if($row['extension']) $equipos[]="EXTENSIÓN";
                    if($row['canon']) $equipos[]="CAÑÓN";
                    if($row['otro_equipo']) $equipos[]=$row['otro_equipo'].($row['otro_cantidad']>0?" x{$row['otro_cantidad']}":"");
                ?>
                <tr>
                    <td>#<?php echo $row['id']; ?></td>
                    <td><?php echo date('d/m/Y H:i',strtotime($row['fecha_solicitud'])); ?></td>
                    <td><div class="equipos"><?php foreach($equipos as $e){echo "<span class='equipo-tag'>$e</span>";} ?></div></td>
                    <td><?php echo htmlspecialchars($row['unidad_aprendizaje']); ?></td>
                    <td><?php echo htmlspecialchars($row['profesor']); ?></td>
                    <td><span class="badge badge-<?php echo $row['estado']; ?>"><?php echo strtoupper($row['estado']); ?></span></td>
                    <td><?php echo $row['admin_aprobo'] ?: '-'; ?></td>
                    <td><?php echo $row['admin_entregador'] ?: '-'; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <a href="usuarios.php" class="btn-back"><i class="fas fa-arrow-left"></i> Volver</a>
</div>
</body>
</html>