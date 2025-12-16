<?php
session_start();

// Aquí podrías agregar autenticación real en una base de datos
$usuario_correcto = 'esteban';
$clave_correcta = '12345';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $clave = $_POST['clave'] ?? '';

    if ($usuario === $usuario_correcto && $clave === $clave_correcta) {
        $_SESSION['loged_in'] = true;
        header("Location: confirmar_reservas_barbero.php");
        exit;
    } else {
        $error = "Credenciales incorrectas.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Barbero</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>Barbería Aurora</h1>
    <p>Acceso para Barbero</p>
</header>

<main>
    <section class="login">
        <h2>Iniciar sesión</h2>

        <?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>

        <form method="POST">
            <label>Usuario</label>
            <input type="text" name="usuario" required>

            <label>Clave</label>
            <input type="password" name="clave" required>

            <button type="submit">Ingresar</button>
        </form>
    </section>
</main>

<footer>© 2025 Barbería Aurora</footer>

</body>
</html>
