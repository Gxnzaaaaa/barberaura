<?php
session_start();

// Verificar si el barbero está logueado
if (!isset($_SESSION['loged_in']) || $_SESSION['loged_in'] !== true) {
    header("Location: login_barbero.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "barberia_aurora");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Obtener reservas pendientes (estado = 'pendiente')
$query = "
    SELECT id, nombre, fecha, hora 
    FROM reservas 
    WHERE estado = 'pendiente'
    ORDER BY fecha, hora
";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmar Reservas - Barbería Aurora</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>Barbería Aurora</h1>
    <p>Confirmación de Reservas</p>
</header>

<main>
    <section class="reservas-confirmar">
        <h2>Reservas Pendientes</h2>

        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($row['fecha']); ?></td>
                            <td><?php echo htmlspecialchars($row['hora']); ?></td>
                            <td>
                                <a href="confirmar.php?id=<?php echo $row['id']; ?>" class="confirmar">Confirmar</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No hay reservas pendientes.</p>
        <?php endif; ?>
    </section>
</main>

<footer>© 2025 Barbería Aurora</footer>

</body>
</html>
