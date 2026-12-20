const botonTarea = document.getElementById('botonCrearTarea');

botonTarea.addEventListener('click', function() {
    const modalTarea = document.getElementById('modalTareas');

    modalTarea.classList.remove('hidden');
});

const tarjetas = document.querySelectorAll(".tarjetaTarea");
const columnas = document.querySelectorAll(".columna");

// Arrastrar tarea

tarjetas.forEach(function(tarjeta) {

    tarjeta.addEventListener("dragstart", function(evento) {

        evento.dataTransfer.setData("text/plain", tarjeta.id);

    });

});

// Soltar tarea

columnas.forEach(function(columna) {

    columna.addEventListener("dragover", function(evento) {
        evento.preventDefault();
    });

    columna.addEventListener("drop", async function(evento) {

        evento.preventDefault();

        const id = evento.dataTransfer.getData("text/plain");
        const tarjeta = document.getElementById(id);
        const destino = columna.querySelector("div");

        let estado;

        if (destino.id === "porHacer") {
            estado = 1;
        } else if (destino.id === "enProgreso") {
            estado = 2;
        } else {
            estado = 3;
        }

        const respuesta = await fetch("/tarea/" + id, {
            method: "PUT",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                id_estado: estado
            })
        });

        if (respuesta.ok) {
            destino.appendChild(tarjeta);
        } else {
            alert("No se pudo mover la tarea");
        }

        window.location.reload();

    });

});