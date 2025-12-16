<?php
$conn = new mysqli("localhost", "root", "", "barberia_aurora");

if ($conn->connect_error) {
    echo "Error de conexión";
    exit;
}

$nombre = $_POST['nombre'];
$fecha  = $_POST['fecha'];
$hora   = $_POST['hora'];

// Verificar hora duplicada
$verificar = $conn->prepare(
    "SELECT id FROM reservas WHERE fecha = ? AND hora = ?"
);
$verificar->bind_param("ss", $fecha, $hora);
$verificar->execute();
$verificar->store_result();

if ($verificar->num_rows > 0) {
    echo "ocupada";
    exit;
}

$stmt = $conn->prepare(
    "INSERT INTO reservas (nombre, fecha, hora) VALUES (?, ?, ?)"
);
$stmt->bind_param("sss", $nombre, $fecha, $hora);
$stmt->execute();

echo "ok";
