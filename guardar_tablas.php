<?php
include 'config/database.php';

// Verificar que se envió el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Recibir todos los datos del formulario
    $nombre = $_POST['nombre_completo'];
    $cuenta = $_POST['no_cuenta'];
    $aula = $_POST['aula'];
    $telefono = $_POST['telefono'];
    $unidad = $_POST['unidad_aprendizaje'];
    $profesor = $_POST['profesor'];
    
    // Equipos (si no vienen, son 0)
    $hdmi = isset($_POST['hdmi']) ? $_POST['hdmi'] : 0;
    $vga = isset($_POST['vga']) ? $_POST['vga'] : 0;
    $control = isset($_POST['control']) ? $_POST['control'] : 0;
    $extension = isset($_POST['extension']) ? $_POST['extension'] : 0;
    $mimio = isset($_POST['mimio']) ? $_POST['mimio'] : 0;
    $canon = isset($_POST['canon']) ? $_POST['canon'] : 0;
    $bocinas = isset($_POST['bocinas']) ? $_POST['bocinas'] : 0;
    
    // Otro equipo
    $otro_equipo = $_POST['otro_equipo'];
    $otro_cantidad = $_POST['otro_cantidad'];
    
    // Crear la consulta SQL
    $sql = "INSERT INTO solicitudes (
        nombre_completo, no_cuenta, aula, telefono,
        unidad_aprendizaje, profesor,
        hdmi, vga, control, extension, mimio, canon, bocinas,
        otro_equipo, otro_cantidad
    ) VALUES (
        '$nombre', '$cuenta', '$aula', '$telefono',
        '$unidad', '$profesor',
        $hdmi, $vga, $control, $extension, $mimio, $canon, $bocinas,
        '$otro_equipo', $otro_cantidad
    )";
    
    // Ejecutar la consulta
    if ($conn->query($sql)) {
        $id = $conn->insert_id; // Obtener el ID generado
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Solicitud Exitosa</title>
            <link rel="stylesheet" href="css/style.css">
        </head>
        <body>
            <div class="mensaje-exito">
                <h1>✅ ¡Solicitud Registrada!</h1>
                <p>Tu número de solicitud es: <strong>#<?php echo $id; ?></strong></p>
                <p>Pronto recibirás respuesta.</p>
                <a href="index.php" class="btn-solicitar">Volver al inicio</a>
            </div>
        </body>
        </html>
        <?php
    } else {
        echo "Error: " . $conn->error;
    }
    
    $conn->close();
} else {
    // Si alguien intenta acceder directamente, redirigir al formulario
    header('Location: index.php');
}
?>