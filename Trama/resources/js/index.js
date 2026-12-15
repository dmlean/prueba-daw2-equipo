alert("Java funciona");

function crearTarea() {

    let nombre = prompt("Escribe el nombre de la tarea:");

    if (nombre != null && nombre != "") {

        let tarea = document.createElement("div");

        tarea.className = "tarjetaTarea";
        tarea.textContent = nombre;
        tarea.draggable = true;

        document.getElementById("porHacer").appendChild(tarea);
    }
}

window.crearTarea = crearTarea;

function crearProyecto() {

    let nombre = prompt("Escribe el nombre del proyecto:");

    if (nombre != null && nombre.trim() != "") {

        let tarjeta = document.createElement("div");
        tarjeta.className = "tarjeta";

        let titulo = document.createElement("h3");
        titulo.textContent = nombre;

        let boton = document.createElement("button");
        boton.textContent = "Abrir proyecto";

        boton.onclick = function() {
            window.location.href = "/tablero";
        };

        tarjeta.appendChild(titulo);
        tarjeta.appendChild(boton);

        document.getElementById("listaProyectos").appendChild(tarjeta);
    }
}