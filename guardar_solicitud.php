<?php
session_start();
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Datos del formulario
    $nombre_completo = $conn->real_escape_string($_POST['nombre_completo'] ?? '');
    $no_cuenta = $conn->real_escape_string($_POST['no_cuenta'] ?? '');
    $aula = $conn->real_escape_string($_POST['aula'] ?? '');
    $telefono = $conn->real_escape_string($_POST['telefono'] ?? '');
    $unidad_aprendizaje = $conn->real_escape_string($_POST['unidad_aprendizaje'] ?? '');
    $profesor = $conn->real_escape_string($_POST['profesor'] ?? '');
    $carrera = $conn->real_escape_string($_POST['carrera'] ?? '');
    
    // Equipos solicitados (nombres de columnas correctos)
    $hdmi = isset($_POST['hdmi']) ? 1 : 0;
    $vga = isset($_POST['vga']) ? 1 : 0;
    $control = isset($_POST['control']) ? 1 : 0;
    $mimio = isset($_POST['mimio']) ? 1 : 0;
    $bocinas = isset($_POST['bocinas']) ? 1 : 0;
    $extension = isset($_POST['extension']) ? 1 : 0;
    $canon = isset($_POST['canon']) ? 1 : 0;
    
    // Otros equipos
    $otro_equipo = $conn->real_escape_string($_POST['otro_equipo'] ?? '');
    $otro = empty($otro_equipo) ? 0 : 1;
    
    // Fecha de solicitud (la pone el alumno al crear)
    $fecha_solicitud = date('Y-m-d H:i:s');
    
    $sql = "INSERT INTO solicitudes (
        nombre_completo,
        no_cuenta,
        aula,
        telefono,
        unidad_aprendizaje,
        profesor,
        carrera,
        hdmi,
        vga,
        control,
        mimio,
        bocinas,
        extension,
        canon,
        otro,
        otro_texto,
        fecha_solicitud,
        estado
    ) VALUES (
        '$nombre_completo',
        '$no_cuenta',
        '$aula',
        '$telefono',
        '$unidad_aprendizaje',
        '$profesor',
        '$carrera',
        $hdmi,
        $vga,
        $control,
        $mimio,
        $bocinas,
        $extension,
        $canon,
        $otro,
        '$otro_texto',
        '$fecha_solicitud',
        'pendiente'
    )";
    
    if ($conn->query($sql)) {
        $id = $conn->insert_id;
        header('Location: index.php');
        exit();
    } else {
        header('Location: index.php?error=' . urlencode('Error al guardar solicitud: ' . $conn->error));
        exit();
    }
} else {
    header('Location: index.php');
    exit();
}
?>