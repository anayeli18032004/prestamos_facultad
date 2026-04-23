<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Obtener filtros si existen
$filtro_estado = isset($_GET['estado']) ? $_GET['estado'] : '';
$filtro_carrera = isset($_GET['carrera']) ? $_GET['carrera'] : '';
$filtro_fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';

$sql = "SELECT * FROM solicitudes WHERE 1=1";
if ($filtro_estado) $sql .= " AND estado = '$filtro_estado'";
if ($filtro_carrera) $sql .= " AND carrera = '$filtro_carrera'";
if ($filtro_fecha) $sql .= " AND DATE(fecha_solicitud) = '$filtro_fecha'";
$sql .= " ORDER BY id DESC";

$result = $conn->query($sql);

// Configurar headers para Excel
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="solicitudes_' . date('Y-m-d') . '.xls"');
header('Cache-Control: max-age=0');

echo '<table border="1">';
echo '<tr>';
echo '<th>ID</th>';
echo '<th>Fecha Solicitud</th>';
echo '<th>Hora Solicitud</th>';
echo '<th>Nombre Completo</th>';
echo '<th>No. Cuenta</th>';
echo '<th>Aula</th>';
echo '<th>Teléfono</th>';
echo '<th>Unidad de Aprendizaje</th>';
echo '<th>Profesor</th>';
echo '<th>Carrera</th>';
echo '<th>HDMI</th>';
echo '<th>VGA</th>';
echo '<th>CONTROL</th>';
echo '<th>EXTENSIÓN</th>';
echo '<th>MIMIO</th>';
echo '<th>CANÓN</th>';
echo '<th>BOCINAS</th>';
echo '<th>OTRO Equipo</th>';
echo '<th>OTRO Cantidad</th>';
echo '<th>Fecha Entrega</th>';
echo '<th>Hora Entrega</th>';
echo '<th>Fecha Devolución</th>';
echo '<th>Hora Devolución</th>';
echo '<th>Estado</th>';
echo '</tr>';

while($row = $result->fetch_assoc()) {
    echo '<tr>';
    echo '<td>' . $row['id'] . '</td>';
    echo '<td>' . date('d/m/Y', strtotime($row['fecha_solicitud'])) . '</td>';
    echo '<td>' . date('H:i', strtotime($row['fecha_solicitud'])) . '</td>';
    echo '<td>' . $row['nombre_completo'] . '</td>';
    echo '<td>' . $row['no_cuenta'] . '</td>';
    echo '<td>' . $row['aula'] . '</td>';
    echo '<td>' . $row['telefono'] . '</td>';
    echo '<td>' . $row['unidad_aprendizaje'] . '</td>';
    echo '<td>' . $row['profesor'] . '</td>';
    echo '<td>' . $row['carrera'] . '</td>';
    echo '<td>' . $row['hdmi'] . '</td>';
    echo '<td>' . $row['vga'] . '</td>';
    echo '<td>' . $row['control'] . '</td>';
    echo '<td>' . $row['extension'] . '</td>';
    echo '<td>' . $row['mimio'] . '</td>';
    echo '<td>' . $row['canon'] . '</td>';
    echo '<td>' . $row['bocinas'] . '</td>';
    echo '<td>' . $row['otro_equipo'] . '</td>';
    echo '<td>' . $row['otro_cantidad'] . '</td>';
    echo '<td>' . ($row['fecha_prestamo'] ? date('d/m/Y', strtotime($row['fecha_prestamo'])) : '') . '</td>';
    echo '<td>' . ($row['hora_entrega'] ?? '') . '</td>';
    echo '<td>' . ($row['fecha_devolucion'] ? date('d/m/Y', strtotime($row['fecha_devolucion'])) : '') . '</td>';
    echo '<td>' . ($row['hora_devolucion'] ?? '') . '</td>';
    echo '<td>' . strtoupper($row['estado']) . '</td>';
    echo '</tr>';
}

echo '</table>';

$conn->close();
?>