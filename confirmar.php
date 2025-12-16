<?php
session_start();

// Verificar si el barbero está logueado
if (!isset($_SESSION['loged_in']) || $_SESSION['loged_in'] !== true) {
    header("Location: login_barbero.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "barberia_aurora");

if ($conn->connect_error) {
    die("Error de conexión");
}

$id = $_GET['id'] ?? null;

if ($id) {
    // Actualizar la reserva para confirmarla
    $update = $conn->prepare("UPDATE reservas SET estado = 'confirmada' WHERE id = ?");
    $update->bind_param("i", $id);
    $update->execute();

    header("Location: confirmar_reservas_barbero.php"); // Regresar a la página de reservas pendientes
    exit;
}
?>
