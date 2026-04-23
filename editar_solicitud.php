<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");
$id = (int)$_GET['id'];
$solicitud = $conn->query("SELECT * FROM solicitudes WHERE id = $id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $conn->real_escape_string($_POST['nombre_completo']);
    $cuenta = $conn->real_escape_string($_POST['no_cuenta']);
    $aula = $conn->real_escape_string($_POST['aula']);
    $telefono = $conn->real_escape_string($_POST['telefono']);
    $unidad = $conn->real_escape_string($_POST['unidad_aprendizaje']);
    $profesor = $conn->real_escape_string($_POST['profesor']);
    $carrera = $conn->real_escape_string($_POST['carrera']);
    $estado = $conn->real_escape_string($_POST['estado']);
    $fecha_hora = $conn->real_escape_string($_POST['fecha_hora']);
    
    $hdmi = (int)$_POST['hdmi'];
    $vga = (int)$_POST['vga'];
    $control = (int)$_POST['control'];
    $extension = (int)$_POST['extension'];
    $mimio = (int)$_POST['mimio'];
    $canon = (int)$_POST['canon'];
    $bocinas = (int)$_POST['bocinas'];
    $otro_equipo = $conn->real_escape_string($_POST['otro_equipo']);
    $otro_cantidad = (int)$_POST['otro_cantidad'];
    
    $sql = "UPDATE solicitudes SET 
        nombre_completo='$nombre', no_cuenta='$cuenta', aula='$aula', telefono='$telefono',
        unidad_aprendizaje='$unidad', profesor='$profesor', carrera='$carrera',
        fecha_solicitud='$fecha_hora', estado='$estado',
        hdmi=$hdmi, vga=$vga, control=$control, extension=$extension, mimio=$mimio, canon=$canon, bocinas=$bocinas,
        otro_equipo='$otro_equipo', otro_cantidad=$otro_cantidad
        WHERE id=$id";
    
    if ($conn->query($sql)) {
        header("Location: listar_solicitudes.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Editar Solicitud</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { background: #e0e0e0; font-family: Arial; padding: 30px; }
.container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
h1 { color: #1e3c72; margin-bottom: 20px; }
.row { display: flex; gap: 30px; }
.col { flex: 1; }
.form-group { margin-bottom: 15px; }
.form-group label { display: block; font-weight: bold; font-size: 12px; margin-bottom: 5px; }
.form-group input, .form-group select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 5px; }
.equipos-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin: 15px 0; }
.equipo-item { display: flex; justify-content: space-between; align-items: center; background: #f9f9f9; padding: 8px 12px; border-radius: 6px; }
.equipo-item input { width: 60px; padding: 5px; text-align: center; }
.buttons { margin-top: 20px; display: flex; gap: 15px; }
.btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
.btn-primary { background: #28a745; color: white; }
.btn-secondary { background: #6c757d; color: white; text-decoration: none; }
@media (max-width: 700px) { .row { flex-direction: column; } }
</style>
</head>
<body>
<div class="container">
    <h1>✏️ Editar Solicitud #<?php echo $id; ?></h1>
    <form method="POST">
        <div class="row">
            <div class="col">
                <div class="form-group"><label>Nombre</label><input type="text" name="nombre_completo" value="<?php echo $solicitud['nombre_completo']; ?>" required></div>
                <div class="form-group"><label>Cuenta</label><input type="text" name="no_cuenta" value="<?php echo $solicitud['no_cuenta']; ?>" required></div>
                <div class="form-group"><label>Aula</label><input type="text" name="aula" value="<?php echo $solicitud['aula']; ?>"></div>
                <div class="form-group"><label>Teléfono</label><input type="text" name="telefono" value="<?php echo $solicitud['telefono']; ?>" required></div>
                <div class="form-group"><label>Unidad</label><input type="text" name="unidad_aprendizaje" value="<?php echo $solicitud['unidad_aprendizaje']; ?>" required></div>
                <div class="form-group"><label>Profesor</label><input type="text" name="profesor" value="<?php echo $solicitud['profesor']; ?>" required></div>
                <div class="form-group"><label>Carrera</label>
                    <select name="carrera">
                        <option <?php echo $solicitud['carrera']=='Psicología'?'selected':''; ?>>Psicología</option>
                        <option <?php echo $solicitud['carrera']=='Educación'?'selected':''; ?>>Educación</option>
                        <option <?php echo $solicitud['carrera']=='Trabajo Social'?'selected':''; ?>>Trabajo Social</option>
                        <option <?php echo $solicitud['carrera']=='Cultura Física y Deporte'?'selected':''; ?>>Cultura Física y Deporte</option>
                    </select>
                </div>
                <div class="form-group"><label>Fecha y Hora</label><input type="datetime-local" name="fecha_hora" value="<?php echo date('Y-m-d\TH:i', strtotime($solicitud['fecha_solicitud'])); ?>"></div>
                <div class="form-group"><label>Estado</label>
                    <select name="estado">
                        <option <?php echo $solicitud['estado']=='pendiente'?'selected':''; ?>>pendiente</option>
                        <option <?php echo $solicitud['estado']=='aprobado'?'selected':''; ?>>aprobado</option>
                        <option <?php echo $solicitud['estado']=='entregado'?'selected':''; ?>>entregado</option>
                        <option <?php echo $solicitud['estado']=='devuelto'?'selected':''; ?>>devuelto</option>
                    </select>
                </div>
            </div>
            <div class="col">
                <div class="equipos-grid">
                    <div class="equipo-item"><label>HDMI</label><input type="number" name="hdmi" value="<?php echo $solicitud['hdmi']; ?>" min="0"></div>
                    <div class="equipo-item"><label>VGA</label><input type="number" name="vga" value="<?php echo $solicitud['vga']; ?>" min="0"></div>
                    <div class="equipo-item"><label>CONTROL</label><input type="number" name="control" value="<?php echo $solicitud['control']; ?>" min="0"></div>
                    <div class="equipo-item"><label>EXTENSIÓN</label><input type="number" name="extension" value="<?php echo $solicitud['extension']; ?>" min="0"></div>
                    <div class="equipo-item"><label>MIMIO</label><input type="number" name="mimio" value="<?php echo $solicitud['mimio']; ?>" min="0"></div>
                    <div class="equipo-item"><label>CANÓN</label><input type="number" name="canon" value="<?php echo $solicitud['canon']; ?>" min="0"></div>
                    <div class="equipo-item"><label>BOCINAS</label><input type="number" name="bocinas" value="<?php echo $solicitud['bocinas']; ?>" min="0"></div>
                </div>
                <div class="form-group"><label>OTRO</label><input type="text" name="otro_equipo" value="<?php echo $solicitud['otro_equipo']; ?>"></div>
                <div class="form-group"><label>Cantidad Otro</label><input type="number" name="otro_cantidad" value="<?php echo $solicitud['otro_cantidad']; ?>"></div>
            </div>
        </div>
        <div class="buttons">
            <button type="submit" class="btn btn-primary">💾 Guardar Cambios</button>
            <a href="listar_solicitudes.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
</body>
</html>