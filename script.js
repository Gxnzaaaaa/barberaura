const form = document.getElementById("formReserva");
const tabla = document.getElementById("tablaReservas");

form.addEventListener("submit", function (e) {
    e.preventDefault();

    const datos = new FormData(form);

    fetch("guardar_reserva.php", {
        method: "POST",
        body: datos
    })
    .then(res => res.text())
    .then(respuesta => {
        if (respuesta === "ok") {
            cargarReservas();
            form.reset();
        } else {
            alert("Esa hora ya está ocupada");
        }
    });
});

function cargarReservas() {
    fetch("obtener_reservas.php")
        .then(res => res.json())
        .then(data => {
            tabla.innerHTML = "";
            data.forEach(r => {
                tabla.innerHTML += `
                    <tr>
                        <td>${r.nombre}</td>
                        <td>${r.fecha}</td>
                        <td>${r.hora}</td>
                        <td>${r.estado === 'pendiente' ? 'Pendiente' : 'Confirmada'}</td>
                    </tr>
                `;
            });
        });
}


cargarReservas();
