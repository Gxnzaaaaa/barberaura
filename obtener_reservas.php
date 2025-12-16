<?php
// obtener_reservas.php
$conn = new mysqli("localhost", "root", "", "barberia_aurora");

$query = "SELECT nombre, fecha, hora, estado FROM reservas ORDER BY fecha, hora";
$result = $conn->query($query);

$reservas = [];
while ($row = $result->fetch_assoc()) {
    $reservas[] = $row;
}

header('Content-Type: application/json');
echo json_encode($reservas);
