<?php
session_start();
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$id = (int)$_GET['id'];
$usuario = $conn->query("SELECT * FROM usuarios WHERE id = $id")->fetch_assoc();
$solicitudes = $conn->query("SELECT * FROM solicitudes WHERE no_cuenta = '{$usuario['no_cuenta']}' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detalles de <?php echo $usuario['nombre']; ?></title>
    <style>
        body{font-family:Arial;background:#f0f2f5;padding:20px;}
        .header{background:#1e3c72;color:white;padding:20px;border-radius:10px;}
        .card{background:white;border-radius:10px;padding:20px;margin-top:20px;}
        table{width:100%;border-collapse:collapse;}
        th{background:#1e3c72;color:white;padding:10px;text-align:left;}
        td{padding:10px;border-bottom:1px solid #ddd;}
        .btn-back{background:#6c757d;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;display:inline-block;margin-top:20px;}
    </style>
</head>
<body>
<div class="header">
    <h1><?php echo $usuario['nombre']; ?></h1>
    <p>Cuenta: <?php echo $usuario['no_cuenta']; ?> | Último login: <?php echo $usuario['ultimo_login'] ?: 'Nunca'; ?></p>
</div>

<div class="card">
    <h2>Historial de solicitudes</h2>
    <table>
        <thead>
            <tr><th>ID</th><th>Fecha</th><th>Aula</th><th>Equipo</th><th>N° Insumo</th><th>Estado</th><th>Aprobado por</th><th>Eliminado por</th></tr>
        </thead>
        <tbody>
            <?php while($row = $solicitudes->fetch_assoc()):
                $equipo = $row['control'] ? 'CONTROL' : ($row['hdmi'] ? 'HDMI' : 'VGA');
            ?>
            <tr>
                <td>#<?php echo $row['id']; ?></td>
                <td><?php echo date('d/m/Y', strtotime($row['fecha_solicitud'])); ?></td>
                <td><?php echo $row['aula']; ?></td>
                <td><?php echo $equipo; ?></td>
                <td><?php echo $row['insumo_asignado'] ?: '-'; ?></td>
                <td><?php echo $row['estado']; ?></td>
                <td><?php echo $row['admin_aprobo'] ?: '-'; ?></td>
                <td><?php echo $row['admin_elimino'] ?: '-'; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<a href="usuarios.php" class="btn-back">← Volver</a>
</body>
</html>