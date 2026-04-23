<?php
session_start();
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Obtener filtros
$filtro_estado = isset($_GET['estado']) ? $_GET['estado'] : '';
$filtro_carrera = isset($_GET['carrera']) ? $_GET['carrera'] : '';
$filtro_fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';

// Construir consulta con filtros
$sql = "SELECT * FROM solicitudes WHERE 1=1";
if ($filtro_estado) $sql .= " AND estado = '$filtro_estado'";
if ($filtro_carrera) $sql .= " AND carrera = '$filtro_carrera'";
if ($filtro_fecha) $sql .= " AND DATE(fecha_solicitud) = '$filtro_fecha'";
$sql .= " ORDER BY id DESC";

$solicitudes = $conn->query($sql);

// Obtener carreras para filtro
$carreras = $conn->query("SELECT DISTINCT carrera FROM solicitudes WHERE carrera IS NOT NULL AND carrera != ''");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitudes de Préstamo | Facultad de Ciencias</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
            min-height: 100vh;
            padding: 30px;
        }

        /* Contenedor principal */
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            border-radius: 24px;
            padding: 30px;
            margin-bottom: 30px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.05) 1%, transparent 1%);
            background-size: 50px 50px;
            animation: moveBackground 30s linear infinite;
        }

        @keyframes moveBackground {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .header-content {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .header p {
            opacity: 0.8;
            font-size: 14px;
        }

        .header-buttons {
            display: flex;
            gap: 12px;
        }

        .btn-header {
            background: rgba(255,255,255,0.15);
            color: white;
            padding: 10px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
        }

        .btn-header:hover {
            background: rgba(255,255,255,0.25);
            transform: translateY(-2px);
        }

        /* Barra de filtros */
        .filters-bar {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 30px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: flex-end;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .filter-group {
            flex: 1;
            min-width: 150px;
        }

        .filter-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #6c757d;
            margin-bottom: 6px;
            text-transform: uppercase;
        }

        .filter-group select, .filter-group input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            background: white;
        }

        .filter-group select:focus, .filter-group input:focus {
            outline: none;
            border-color: #1e3c72;
        }

        .btn-filter {
            background: #1e3c72;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 42px;
        }

        .btn-filter:hover {
            background: #2a5298;
        }

        .btn-clear {
            background: #6c757d;
        }

        /* Tabla */
        .table-container {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8f9fa;
            padding: 16px 12px;
            text-align: left;
            font-size: 13px;
            font-weight: 700;
            color: #1e3c72;
            border-bottom: 2px solid #e9ecef;
        }

        td {
            padding: 14px 12px;
            font-size: 13px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }

        tr:hover {
            background: #fafbfc;
        }

        .equipos-list {
            max-width: 200px;
            font-size: 12px;
            line-height: 1.4;
        }

        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-pendiente { background: #fff3cd; color: #856404; }
        .badge-prestado { background: #cce5ff; color: #004085; }
        .badge-devuelto { background: #d4edda; color: #155724; }
        .badge-aprobado { background: #d1ecf1; color: #0c5460; }
        .badge-rechazado { background: #f8d7da; color: #721c24; }

        .btn-accion {
            padding: 6px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            margin: 0 3px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-editar {
            background: #ffc107;
            color: #333;
        }

        .btn-eliminar {
            background: #dc3545;
            color: white;
        }

        .btn-ver {
            background: #17a2b8;
            color: white;
        }

        .btn-editar:hover, .btn-eliminar:hover, .btn-ver:hover {
            opacity: 0.8;
            transform: translateY(-1px);
        }

        /* Paginación */
        .pagination {
            padding: 20px;
            display: flex;
            justify-content: center;
            gap: 8px;
            border-top: 1px solid #e9ecef;
        }

        .page-btn {
            padding: 8px 12px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            text-decoration: none;
            color: #1e3c72;
            font-size: 13px;
        }

        .page-btn.active {
            background: #1e3c72;
            color: white;
            border-color: #1e3c72;
        }

        /* Footer */
        .footer {
            margin-top: 30px;
            text-align: center;
            padding: 20px;
            color: #6c757d;
            font-size: 12px;
        }

        /* Modal de impresión */
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            .no-print {
                display: none !important;
            }
            .container {
                max-width: 100%;
                margin: 0;
                padding: 20px;
            }
            table {
                font-size: 10px;
            }
            th, td {
                padding: 8px;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            .filters-bar {
                flex-direction: column;
            }
            .filter-group {
                width: 100%;
            }
            .btn-filter, .btn-clear {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Header -->
    <div class="header no-print">
        <div class="header-content">
            <div>
                <h1><i class="fas fa-file-alt"></i> Solicitudes de Préstamo</h1>
                <p>Gestión completa de todas las solicitudes de equipos</p>
            </div>
            <div class="header-buttons">
                <a href="index.php" class="btn-header">
                    <i class="fas fa-arrow-left"></i> Volver al formulario
                </a>
                <a href="javascript:window.print()" class="btn-header">
                    <i class="fas fa-print"></i> Imprimir
                </a>
                <a href="exportar_excel.php" class="btn-header">
                    <i class="fas fa-file-excel"></i> Exportar Excel
                </a>
                <a href="admin/index.php" class="btn-header">
                    <i class="fas fa-shield-alt"></i> Panel Admin
                </a>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="filters-bar no-print">
        <div class="filter-group">
            <label><i class="fas fa-filter"></i> Estado</label>
            <select id="filtro_estado" onchange="aplicarFiltros()">
                <option value="">Todos</option>
                <option value="pendiente" <?php echo $filtro_estado == 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                <option value="prestado" <?php echo $filtro_estado == 'prestado' ? 'selected' : ''; ?>>Prestado</option>
                <option value="devuelto" <?php echo $filtro_estado == 'devuelto' ? 'selected' : ''; ?>>Devuelto</option>
                <option value="aprobado" <?php echo $filtro_estado == 'aprobado' ? 'selected' : ''; ?>>Aprobado</option>
                <option value="rechazado" <?php echo $filtro_estado == 'rechazado' ? 'selected' : ''; ?>>Rechazado</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label><i class="fas fa-graduation-cap"></i> Carrera</label>
            <select id="filtro_carrera" onchange="aplicarFiltros()">
                <option value="">Todas</option>
                <?php while($c = $carreras->fetch_assoc()): ?>
                <option value="<?php echo $c['carrera']; ?>" <?php echo $filtro_carrera == $c['carrera'] ? 'selected' : ''; ?>>
                    <?php echo $c['carrera']; ?>
                </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="filter-group">
            <label><i class="fas fa-calendar"></i> Fecha</label>
            <input type="date" id="filtro_fecha" value="<?php echo $filtro_fecha; ?>" onchange="aplicarFiltros()">
        </div>
        
        <div class="filter-group">
            <label>&nbsp;</label>
            <a href="listar_solicitudes.php" class="btn-filter btn-clear">
                <i class="fas fa-eraser"></i> Limpiar filtros
            </a>
        </div>
    </div>

    <!-- Tabla de solicitudes -->
    <div class="table-container">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha/Hora</th>
                        <th>Solicitante</th>
                        <th>Cuenta</th>
                        <th>Carrera</th>
                        <th>Equipos</th>
                        <th>Entrega</th>
                        <th>Devolución</th>
                        <th>Estado</th>
                        <th class="no-print">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($solicitudes->num_rows == 0): ?>
                    <tr>
                        <td colspan="10" style="text-align: center; padding: 50px;">
                            <i class="fas fa-inbox" style="font-size: 48px; color: #ccc;"></i>
                            <p style="margin-top: 10px;">No hay solicitudes registradas</p>
                        </td>
                    </tr>
                    <?php else: 
                        while($row = $solicitudes->fetch_assoc()):
                            $equipos = [];
                            if($row['hdmi'] > 0) $equipos[] = "HDMI: {$row['hdmi']}";
                            if($row['vga'] > 0) $equipos[] = "VGA: {$row['vga']}";
                            if($row['control'] > 0) $equipos[] = "CONTROL: {$row['control']}";
                            if($row['extension'] > 0) $equipos[] = "EXTENSIÓN: {$row['extension']}";
                            if($row['mimio'] > 0) $equipos[] = "MIMIO: {$row['mimio']}";
                            if($row['canon'] > 0) $equipos[] = "CANÓN: {$row['canon']}";
                            if($row['bocinas'] > 0) $equipos[] = "BOCINAS: {$row['bocinas']}";
                            if($row['otro_equipo']) $equipos[] = "{$row['otro_equipo']}: {$row['otro_cantidad']}";
                            $equipos_texto = count($equipos) > 0 ? implode('<br>', $equipos) : 'Ninguno';
                            
                            $fecha_solicitud = date('d/m/Y H:i', strtotime($row['fecha_solicitud']));
                            $fecha_entrega = $row['fecha_prestamo'] ? date('d/m/Y', strtotime($row['fecha_prestamo'])) . ' ' . ($row['hora_entrega'] ?? '') : '-';
                            $fecha_devolucion = $row['fecha_devolucion'] ? date('d/m/Y', strtotime($row['fecha_devolucion'])) . ' ' . ($row['hora_devolucion'] ?? '') : '-';
                    ?>
                    <tr>
                        <td><strong>#<?php echo $row['id']; ?></strong></td>
                        <td style="font-size: 12px;"><?php echo $fecha_solicitud; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($row['nombre_completo']); ?></strong><br>
                            <small style="color:#666;">Aula: <?php echo $row['aula']; ?></small>
                        </td>
                        <td><?php echo $row['no_cuenta']; ?></td>
                        <td><?php echo $row['carrera'] ?: '-'; ?></td>
                        <td class="equipos-list"><?php echo $equipos_texto; ?></td>
                        <td style="font-size: 12px;"><?php echo $fecha_entrega; ?></td>
                        <td style="font-size: 12px;"><?php echo $fecha_devolucion; ?></td>
                        <td>
                            <span class="badge badge-<?php echo $row['estado']; ?>">
                                <?php echo strtoupper($row['estado']); ?>
                            </span>
                        </td>
                        <td class="no-print">
                            <a href="editar_solicitud.php?id=<?php echo $row['id']; ?>" class="btn-accion btn-editar">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <a href="eliminar_solicitud.php?id=<?php echo $row['id']; ?>" class="btn-accion btn-eliminar" onclick="return confirm('¿Eliminar esta solicitud?')">
                                <i class="fas fa-trash"></i> Eliminar
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer no-print">
        <p>© <?php echo date('Y'); ?> Facultad de Ciencias - Sistema de Préstamo de Equipos</p>
        <p style="margin-top: 5px; font-size: 11px;">Total de solicitudes: <?php echo $solicitudes->num_rows; ?></p>
    </div>
</div>

<script>
    function aplicarFiltros() {
        var estado = document.getElementById('filtro_estado').value;
        var carrera = document.getElementById('filtro_carrera').value;
        var fecha = document.getElementById('filtro_fecha').value;
        
        var url = 'listar_solicitudes.php?';
        if(estado) url += 'estado=' + estado + '&';
        if(carrera) url += 'carrera=' + encodeURIComponent(carrera) + '&';
        if(fecha) url += 'fecha=' + fecha;
        
        window.location.href = url;
    }
</script>
</body>
</html>
<?php $conn->close(); ?>