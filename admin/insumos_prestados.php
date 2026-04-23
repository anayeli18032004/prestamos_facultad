<?php
session_start();
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) die("Error de conexión");
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Agregar insumo
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['agregar'])) {
    $tipo = $_POST['tipo'];
    $numero = $_POST['numero_inventario'];
    $conn->query("INSERT INTO insumos (tipo, numero_inventario) VALUES ('$tipo', '$numero')");
    $mensaje = "✅ Insumo agregado";
}

// Eliminar insumo
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $conn->query("DELETE FROM insumos WHERE id = $id");
    header('Location: insumos.php');
    exit();
}

$insumos = $conn->query("SELECT * FROM insumos ORDER BY tipo, numero_inventario");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insumos</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Inter',sans-serif;background:#f0f2f5;padding:30px;}
        .container{max-width:1000px;margin:0 auto;}
        .header{background:linear-gradient(135deg,#1e3c72,#2a5298);color:white;padding:25px;border-radius:20px;margin-bottom:30px;}
        .card{background:white;border-radius:16px;padding:25px;margin-bottom:20px;}
        .form-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:15px;margin-bottom:20px;}
        .campo{display:flex;flex-direction:column;gap:5px;}
        .campo label{font-weight:600;font-size:13px;}
        .campo input,.campo select{padding:10px;border:1px solid #ddd;border-radius:8px;}
        .btn-agregar{background:#28a745;color:white;padding:10px;border:none;border-radius:8px;cursor:pointer;}
        .tabla{width:100%;border-collapse:collapse;}
        .tabla th{background:#1e3c72;color:white;padding:12px;text-align:left;}
        .tabla td{padding:12px;border-bottom:1px solid #eee;}
        .btn-eliminar{background:#dc3545;color:white;padding:5px 10px;border-radius:5px;text-decoration:none;font-size:12px;}
        .btn-back{background:#6c757d;color:white;padding:10px 20px;border-radius:8px;text-decoration:none;display:inline-block;}
        .mensaje{background:#d4edda;color:#155724;padding:12px;border-radius:8px;margin-bottom:20px;}
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1><i class="fas fa-boxes"></i> Gestión de Insumos</h1>
        <p>Dar de alta equipos con número de inventario</p>
    </div>

    <div class="card">
        <h2 style="color:#1e3c72;margin-bottom:20px;">➕ Agregar nuevo insumo</h2>
        <?php if(isset($mensaje)): ?>
            <div class="mensaje"><?php echo $mensaje; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-grid">
                <div class="campo">
                    <label>Tipo</label>
                    <select name="tipo" required>
                        <option value="HDMI">HDMI</option>
                        <option value="VGA">VGA</option>
                        <option value="CONTROL">CONTROL</option>
                        <option value="MIMIO">MIMIO</option>
                        <option value="BOCINAS">BOCINAS</option>
                        <option value="EXTENSION">EXTENSIÓN</option>
                        <option value="CANON">CAÑÓN</option>
                    </select>
                </div>
                <div class="campo">
                    <label>Número de inventario</label>
                    <input type="text" name="numero_inventario" placeholder="Ej: CTRL-001" required>
                </div>
                <div class="campo">
                    <label>&nbsp;</label>
                    <button type="submit" name="agregar" class="btn-agregar"><i class="fas fa-save"></i> Agregar</button>
                </div>
            </div>
        </form>
    </div>

    <div class="card">
        <h2 style="color:#1e3c72;margin-bottom:20px;">📋 Lista de insumos</h2>
        <table class="tabla">
            <thead>
                <tr><th>ID</th><th>Tipo</th><th>Número</th><th>Estado</th><th>Acción</th></tr>
            </thead>
            <tbody>
                <?php while($row = $insumos->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['tipo']; ?></td>
                    <td><strong><?php echo $row['numero_inventario']; ?></strong></td>
                    <td><?php echo $row['estado']; ?></td>
                    <td><a href="?eliminar=<?php echo $row['id']; ?>" class="btn-eliminar" onclick="return confirm('¿Eliminar?')"><i class="fas fa-trash"></i></a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <a href="index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Volver</a>
</div>
</body>
</html>