<?php
session_start();
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tipo = $_POST['tipo'];
    $numero = $_POST['numero_inventario'];
    $conn->query("INSERT INTO insumos (tipo, numero_inventario) VALUES ('$tipo', '$numero')");
    echo "<script>alert('✅ Insumo agregado'); window.location='insumos.php';</script>";
}

if (isset($_GET['eliminar'])) {
    $conn->query("DELETE FROM insumos WHERE id = ".$_GET['eliminar']);
    header('Location: insumos.php');
}

/* 🔥 NUEVO: liberar insumo (volver a disponible) */
if (isset($_GET['liberar'])) {
    $conn->query("UPDATE insumos SET estado='disponible' WHERE id = ".$_GET['liberar']);
    header('Location: insumos.php');
}

$insumos = $conn->query("SELECT * FROM insumos ORDER BY tipo");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Insumos</title>
    <style>
        body{
            font-family:Arial;
            background:#f0f2f5;
            padding:20px;
        }

        .card{
            background:white;
            border-radius:10px;
            padding:20px;
            max-width:800px;
            margin:0 auto;
        }

        h2{
            color:#0c6a18;
        }

        input,select{
            padding:8px;
            margin:5px;
            border:1px solid #ddd;
            border-radius:5px;
        }

        button{
            background:#0c6a18;
            color:white;
            padding:8px 15px;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        th{
            background:#0c6a18;
            color:white;
            padding:10px;
        }

        td{
            padding:10px;
            border-bottom:1px solid #ddd;
        }

        .eliminar{
            background:#dc3545;
            color:white;
            padding:3px 8px;
            text-decoration:none;
            border-radius:3px;
        }

        a{
            color:#0c6a18;
            text-decoration:none;
            font-weight:bold;
        }

        /* 🔥 estilo botón disponible */
        .disponible-btn{
            background:#28a745;
            color:white;
            padding:3px 8px;
            border-radius:3px;
            text-decoration:none;
            margin-right:5px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>📦 Gestión de Insumos</h2>

        <form method="POST">
            <select name="tipo" required>
                <option value="CONTROL">CONTROL</option>
                <option value="HDMI">HDMI</option>
                <option value="VGA">VGA</option>
                <option value="BOCINAS">BOCINAS</option>
                <option value="EXTENSION">EXTENSIÓN</option>
                <option value="CANON">CAÑÓN</option>
            </select>

            <input type="text" name="numero_inventario" placeholder="Número (ej: CTRL-001)" required>

            <button type="submit">➕ Agregar</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tipo</th>
                    <th>Número</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $insumos->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['tipo']; ?></td>
                    <td><strong><?php echo $row['numero_inventario']; ?></strong></td>
                    <td><?php echo $row['estado']; ?></td>
                    <td>

                        <?php if($row['estado'] == 'asignado'): ?>
                            <a href="?liberar=<?php echo $row['id']; ?>" 
                               class="disponible-btn"
                               onclick="return confirm('¿Marcar como disponible?')">
                               Disponible
                            </a>
                        <?php endif; ?>

                        <a href="?eliminar=<?php echo $row['id']; ?>" class="eliminar" onclick="return confirm('¿Eliminar?')">
                            Eliminar
                        </a>

                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <a href="index.php">← Volver</a>
    </div>
</body>
</html>