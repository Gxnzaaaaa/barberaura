<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Barbería Aurora | Reserva de Horas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>Barbería Aurora</h1>
    <p>Reserva tu hora fácilmente</p>
</header>

<main>

    <section class="formulario">
        <h2>Agendar Hora</h2>

        <form id="formReserva">
            <label>Nombre</label>
            <input type="text" id="nombre" name="nombre" required>

            <label>Fecha</label>
            <input type="date" id="fecha" name="fecha" required>

            <label>Hora</label>
            <input type="time" id="hora" name="hora" required>

            <button type="submit">Reservar</button>
        </form>
    </section>

    <section class="reservas">
        <h2>Horas Agendadas</h2>

        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody id="tablaReservas"></tbody>
        </table>
    </section>

</main>

<footer>© 2025 Barbería Aurora</footer>

<script src="js/script.js"></script>
</body>
</html>
