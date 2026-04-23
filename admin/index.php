<?php
session_start();
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if (!isset($_SESSION['admin_id'])) {
header('Location: index.php');    exit();
}

$admin_nombre = $_SESSION['admin_nombre'];
$admin_id = $_SESSION['admin_id'];

// Obtener estadísticas
$total_solicitudes = $conn->query("SELECT COUNT(*) as total FROM solicitudes WHERE eliminado != 1")->fetch_assoc()['total'];
$total_pendientes = $conn->query("SELECT COUNT(*) as total FROM solicitudes WHERE estado='pendiente' AND eliminado != 1")->fetch_assoc()['total'];
$total_aprobados = $conn->query("SELECT COUNT(*) as total FROM solicitudes WHERE estado='aprobado' AND eliminado != 1")->fetch_assoc()['total'];
$total_usuarios = $conn->query("SELECT COUNT(*) as total FROM usuarios WHERE rol = 'usuario'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Panel de Control - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Segoe UI',Arial,sans-serif;background:#f0f2f5;}
        
        .sidebar{
            width:280px;
            background:linear-gradient(180deg,#0c6a18,#0c6a18);
            color:white;
            position:fixed;
            height:100%;
            padding:20px;
            overflow-y:auto;
        }

        .brand-header{display:flex;flex-direction:column;align-items:center;gap:10px;margin-bottom:20px;}
        .brand-logo{max-width:120px;height:auto;border-radius:12px;background:white;padding:8px;}
        .brand-title{font-size:18px;font-weight:bold;}

        .sidebar h3{margin-bottom:30px;text-align:center;font-size:18px;}

        .sidebar p{
            margin-bottom:20px;
            background:rgba(255,255,255,0.1);
            padding:10px;
            border-radius:8px;
            font-size:13px;
        }

        .sidebar a{
            display:block;
            color:white;
            padding:12px;
            text-decoration:none;
            margin:5px 0;
            border-radius:8px;
            transition:all 0.3s;
        }

        .sidebar a:hover{
            background:rgba(255,255,255,0.1);
        }

        .sidebar a.active{
            background:#0c6a18;
            font-weight:bold;
        }
        
        .main-content{margin-left:280px;padding:30px;}

        .header{
            background:white;
            border-radius:15px;
            padding:25px;
            margin-bottom:30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        .header h1{
            color:#0c6a18;
            font-size:28px;
        }

        .logout-btn{
            background:#dc3545;
            color:white;
            padding:10px 25px;
            border-radius:8px;
            text-decoration:none;
            font-weight:600;
        }
        
        .stats-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:20px;
            margin-bottom:30px;
        }

        .stat-card{
            background:white;
            border-radius:15px;
            padding:25px;
            text-align:center;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            border-left:5px solid #0c6a18;
        }

        .stat-card.pendiente{border-left-color:#ffc107;}
        .stat-card.aprobado{border-left-color:#28a745;}
        .stat-card.usuarios{border-left-color:#0c6a18;}
        
        .stat-card h3{
            color:#666;
            font-size:14px;
            margin-bottom:10px;
            text-transform:uppercase;
        }

        .stat-card .numero{
            font-size:42px;
            font-weight:bold;
            color:#0c6a18;
        }

        .stat-card.pendiente .numero{color:#ffc107;}
        .stat-card.aprobado .numero{color:#28a745;}
        .stat-card.usuarios .numero{color:#0c6a18;}
        
        .content-card{
            background:white;
            border-radius:15px;
            padding:25px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        .content-card h2{
            color:#0c6a18;
            margin-bottom:20px;
        }
        
        .btn-principal{
            background:linear-gradient(135deg,#0c6a18,#0c6a18);
            color:white;
            padding:15px 40px;
            border-radius:10px;
            text-decoration:none;
            font-size:16px;
            font-weight:bold;
            display:inline-block;
            margin:15px 0;
            cursor:pointer;
            border:none;
            transition:all 0.3s;
        }

        .btn-principal:hover{
            transform:translateY(-2px);
            box-shadow:0 5px 15px rgba(12,106,24,0.3);
        }
        
        .info-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
            gap:20px;
            margin-top:20px;
        }

        .info-box{
            background:#f9f9f9;
            padding:20px;
            border-radius:10px;
            border-left:4px solid #0c6a18;
        }

        .info-box h4{
            color:#0c6a18;
            margin-bottom:10px;
        }

        .info-box p{
            color:#666;
            font-size:14px;
            line-height:1.6;
        }
        
        @media(max-width:768px){
            .sidebar{width:100%;position:relative;height:auto;}
            .main-content{margin-left:0;}
            .stats-grid{grid-template-columns:1fr;}
            .header{flex-direction:column;gap:15px;text-align:center;}
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand-header">
            <img src="https://www.periodicodigitalgratis.com/gratis/imagen/43583_0431594001605327504.jpg" alt="Logo Facultad" class="brand-logo">
            <div class="brand-title">Facultad de Ciencias de la Conducta</div>
        </div>

        <p><strong>👤 Admin:</strong><br><?php echo htmlspecialchars($admin_nombre); ?></p>

        <hr style="margin:15px 0;border-color:#0c6a18;">

        <a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> Panel de Control</a>
        <a href="solicitudes.php"><i class="fas fa-tasks"></i> Gestionar Solicitudes</a>
        <a href="usuarios.php"><i class="fas fa-users"></i> Usuarios</a>
        <a href="insumos.php"><i class="fas fa-box"></i> Insumos</a>
        <a href="inventario.php"><i class="fas fa-archive"></i> Inventario</a>

        <hr style="margin:15px 0;border-color:#0c6a18;">

        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h1><i class="fas fa-chart-line"></i> Panel de Control</h1>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Salir</a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>📋 Total Solicitudes</h3>
                <div class="numero"><?php echo $total_solicitudes; ?></div>
            </div>
            <div class="stat-card pendiente">
                <h3>⏳ Pendientes</h3>
                <div class="numero"><?php echo $total_pendientes; ?></div>
            </div>
            <div class="stat-card aprobado">
                <h3>✅ Aprobadas</h3>
                <div class="numero"><?php echo $total_aprobados; ?></div>
            </div>
            <div class="stat-card usuarios">
                <h3>👥 Usuarios</h3>
                <div class="numero"><?php echo $total_usuarios; ?></div>
            </div>
        </div>

        <div class="content-card">
            <h2>🚀 Acciones Rápidas</h2>
            
            <div style="background:#e8f4f8;padding:20px;border-radius:10px;border-left:4px solid #0c6a18;margin:15px 0;">
                <a href="solicitudes.php" class="btn-principal">
                    <i class="fas fa-arrow-right"></i> Ir a Solicitudes (<?php echo $total_pendientes; ?> pendientes)
                </a>
            </div>
        </div>

        <div class="content-card">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                  
                </thead>
                <tbody>
                    <?php
                    $solicitudes_recientes = $conn->query("SELECT id, nombre_completo, no_cuenta, estado, fecha_solicitud FROM solicitudes WHERE eliminado != 1 ORDER BY fecha_solicitud DESC LIMIT 10");
                    while($sol = $solicitudes_recientes->fetch_assoc()):
                    ?>
                 
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>