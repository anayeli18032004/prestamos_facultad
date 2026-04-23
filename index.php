<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");
if ($conn->connect_error) die("Error de conexión");
?>

<!DOCTYPE html>
<html lang="es">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Préstamo de Equipos | Facultad de Ciencias de la Conducta </title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0c6a18 0%, #0c6a18 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container { max-width: 900px; margin: 0 auto; }
        .form-card {
            background: white; 
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #0c6a18;
            padding-bottom: 20px;
        }
        .header h1 { color: #0c6a18; font-size: 28px; }
        .header .fecha { color: #666; margin-top: 8px; font-size: 14px; }

        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .campo { display: flex; flex-direction: column; gap: 8px; }
        .campo label { font-weight: 600; color: #0c6a18; font-size: 14px; }
        .campo input, .campo select {
            padding: 12px; border: 1px solid #e0e0e0; border-radius: 12px; font-size: 14px;
            transition: all 0.3s;
        }
        .campo input:focus, .campo select:focus {
            outline: none; border-color: #0c6a18; box-shadow: 0 0 0 3px rgba(12,106,24,0.1);
        }

        .equipos-section { margin: 30px 0; }
        .equipos-section h3 { color: #0c6a18; margin-bottom: 15px; font-size: 18px; }
        .equipos-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; }
        .checkbox-item {
            display: flex; align-items: center; gap: 10px; padding: 10px;
            background: #f8f9fa; border-radius: 12px; cursor: pointer; transition: all 0.3s;
        }
        .checkbox-item:hover { background: #e8f0fe; }
        .checkbox-item input { width: 20px; height: 20px; cursor: pointer; }
        .checkbox-item span { font-size: 14px; font-weight: 500; color: #333; }

        .otro-equipo { display: flex; gap: 15px; margin-top: 15px; align-items: center; }
        .otro-equipo input {
            flex: 1; padding: 12px; border: 1px solid #e0e0e0; border-radius: 12px;
        }
        .otro-equipo input:first-child { flex: 2; }

        .btn-submit {
            width: 100%; padding: 15px;
            background: linear-gradient(135deg, #0c6a18, #0c6a18);
            color: white; border: none; border-radius: 12px;
            font-size: 16px; font-weight: 600; cursor: pointer; margin-top: 30px;
            transition: all 0.3s;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(30,60,114,0.3); }

        .admin-link { text-align: center; margin-top: 20px; }
        .admin-link a { color: white; text-decoration: none; font-size: 14px; opacity: 0.8; }

        /* 🔥 BOTONES (fuera del @media) */
        .admin-btn {
            position: fixed;
            top: 20px;
            left: 20px;
            background: #0c6a18;
            color: white;
            padding: 10px 15px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            z-index: 9999;
        }
        .admin-btn:hover { background: #094d12; }

        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
            .equipos-grid { grid-template-columns: repeat(2, 1fr); }
            .form-card { padding: 25px; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-card">
        <div class="header">
            <img src="logo.jpg" alt="Logo Facultad" style="max-width: 120px; margin-bottom: 10px;">
            <h1><i class="fas fa-university"></i> FACULTAD DE CIENCIAS DE LA CONDUCTA </h1>
            <p class="fecha">2025-2026 | Fecha: <?php echo date('d/m/Y'); ?></p>
        </div>

        <form action="guardar_solicitud.php" method="POST">
            <h3 style="color: #0c6a18; margin-bottom: 20px;">📋 Datos del Solicitante</h3>
            
            <div class="form-grid">
                <div class="campo">
                    <label>Nombre Completo</label>
                    <input type="text" name="nombre_completo" required>
                </div>
                <div class="campo">
                    <label>No. de Cuenta</label>
                    <input type="text" name="no_cuenta" required>
                </div>
                <div class="campo">
                    <label>Aula</label>
                    <input type="text" name="aula" required>
                </div>
                <div class="campo">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" required>
                </div>
                <div class="campo">
                    <label>Unidad de Aprendizaje</label>
                    <input type="text" name="unidad_aprendizaje" required>
                </div>
                <div class="campo">
                    <label>Profesor</label>
                    <input type="text" name="profesor" required>
                </div>
                <div class="campo">
                    <label>Carrera</label>
                    <select name="carrera" required>
                        <option value="">Selecciona una carrera</option>
                        <option value="Psicología">Psicología</option>
                        <option value="Educación">Educación</option>
                        <option value="Trabajo social">Trabajo social</option>
                        <option value="Cultura fisica y deporte">Cultura física y deporte</option>
                    </select>
                </div>
            </div>

            <div class="equipos-section">
                <h3><i class="fas fa-microchip"></i> Equipos a Solicitar</h3>
                <div class="equipos-grid">
                    <label class="checkbox-item"><input type="checkbox" name="hdmi" value="1"> <span>HDMI</span></label>
                    <label class="checkbox-item"><input type="checkbox" name="vga" value="1"> <span>VGA</span></label>
                    <label class="checkbox-item"><input type="checkbox" name="control" value="1"> <span>CONTROL</span></label>
                    <label class="checkbox-item"><input type="checkbox" name="mimio" value="1"> <span>MIMIO</span></label>
                    <label class="checkbox-item"><input type="checkbox" name="bocinas" value="1"> <span>BOCINAS</span></label>
                    <label class="checkbox-item"><input type="checkbox" name="extension" value="1"> <span>EXTENSIÓN</span></label>
                    <label class="checkbox-item"><input type="checkbox" name="canon" value="1"> <span>CAÑÓN</span></label>
                </div>

                <div class="otro-equipo">
                    <input type="text" name="otro_equipo" placeholder="OTRO (especificar): ...">
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-paper-plane"></i> Enviar Solicitud
            </button>
        </form>
    </div>
</div>

<!-- 🔥 BOTONES -->
<a href="admin/login.php" class="admin-btn">
    <i class="fas fa-user-shield"></i> Administrador
</a>

<a href="usuario/index.php" class="admin-btn" style="left: 150px;">
    <i class="fas fa-user"></i> Usuario
</a>

</body>
</html>

</body>
<body>

<a href="admin/login.php" class="admin-btn">
    <i class="fas fa-user-shield"></i> Administrador
</a>
</html>