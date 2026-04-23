<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

// Crear tabla de insumos si no existe
$conn->query("CREATE TABLE IF NOT EXISTS insumos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    numero_inicio INT NOT NULL,
    numero_fin INT NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$insumos = $conn->query("SELECT * FROM insumos ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Insumos</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="header-facultad">
            <img src="https://tuprepaabierta.com/wp-content/uploads/UAEM-a-distancia-una-opcion-para-estudiar-desde-casa.png" style="height: 60px;">
            <h1>Gestión de Insumos</h1>
            <p>Dar de alta insumos y asignar rangos de números</p>
        </div>
        
        <div class="nav-secundaria">
            <a href="index.php">📝 Nueva Solicitud</a>
            <a href="listar_solicitudes.php">📋 Ver Solicitudes</a>
            <a href="gestion_insumos.php">📦 Gestionar Insumos</a>
            <a href="admin/login.php">👑 Panel Admin</a>
        </div>
        
        <div class="form-content">
            <div class="form-two-columns">
                <div class="section">
                    <h3>➕ Dar de Alta Nuevo Insumo</h3>
                    <form action="guardar_insumo.php" method="POST">
                        <div class="form-group">
                            <label>Nombre del Insumo</label>
                            <input type="text" name="nombre" placeholder="Ej. Cable HDMI, Adaptador VGA..." required>
                        </div>
                        <div class="form-group">
                            <label>Número de Inicio</label>
                            <input type="number" name="numero_inicio" placeholder="Ej. 1" required>
                        </div>
                        <div class="form-group">
                            <label>Número Final</label>
                            <input type="number" name="numero_fin" placeholder="Ej. 10" required>
                        </div>
                        <button type="submit" class="btn-primary">➕ Registrar Insumo</button>
                    </form>
                </div>
                
                <div class="section">
                    <h3>📦 Insumos Registrados</h3>
                    <div class="insumos-grid">
                        <?php while($insumo = $insumos->fetch_assoc()): ?>
                        <div class="insumo-card">
                            <h4><?php echo htmlspecialchars($insumo['nombre']); ?></h4>
                            <p><strong>Rango:</strong> <span class="rango"><?php echo $insumo['numero_inicio']; ?> - <?php echo $insumo['numero_fin']; ?></span></p>
                            <p><strong>Total:</strong> <?php echo ($insumo['numero_fin'] - $insumo['numero_inicio'] + 1); ?> unidades</p>
                            <p><small>Registrado: <?php echo date('d/m/Y', strtotime($insumo['fecha_creacion'])); ?></small></p>
                            <a href="eliminar_insumo.php?id=<?php echo $insumo['id']; ?>" class="btn-eliminar" onclick="return confirm('¿Eliminar este insumo?')">🗑️ Eliminar</a>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>