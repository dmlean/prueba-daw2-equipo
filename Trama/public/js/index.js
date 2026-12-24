<<<<<<< HEAD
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

    });

});
=======
// // Recuperar proyectos guardados

// let proyectos = JSON.parse(localStorage.getItem("proyectosTrama"));
// const boton = document.getElementById('crearProyecto');
// let tareas = JSON.parse(localStorage.getItem("tareasTrama")) || [];

// // Crear proyectos iniciales

// if (proyectos === null) {

//     proyectos = [
//         {
//             id: 1,
//             nombre: "Portal del Taller",
//         },
//         {
//             id: 2,
//             nombre: "Guía del Barrio",
//         }
//     ];

//     guardarProyectos();
// }


// // Guardar proyectos

// function guardarProyectos() {

//     localStorage.setItem(
//         "proyectosTrama",
//         JSON.stringify(proyectos)
//     );

// }


// // Mostrar proyectos


// function mostrarProyectos() {

//     const lista = document.getElementById("listaProyectos");

//     lista.innerHTML = "";

//     for (let i = 0; i < proyectos.length; i++) {

//         const proyecto = proyectos[i];

//         const tarjeta = document.createElement("div");
//         tarjeta.className = "tarjeta";

//         const titulo = document.createElement("h3");
//         titulo.textContent = proyecto.nombre;

//         const separador = document.createElement("hr");

//         // Crear contenedor de acciones
//         const acciones = document.createElement("div");
//         acciones.className = "acciones";

//         const abrir = document.createElement("button");
//         abrir.className = "abrir";
//         abrir.textContent = "Abrir proyecto";

//         abrir.onclick = function() {
//             abrirProyecto(proyecto.id);
//         };

//         const borrar = document.createElement("p");
//         borrar.className = "borrar";
//         borrar.textContent = "Eliminar proyecto";

//         borrar.onclick = function() {
//             eliminarProyecto(proyecto.id);
//         };

//         // Añadir botones al contenedor
//         acciones.appendChild(abrir);
//         acciones.appendChild(borrar);

//         // Añadir elementos a la tarjeta
//         tarjeta.appendChild(titulo);
//         tarjeta.appendChild(separador);
//         tarjeta.appendChild(acciones);

//         lista.appendChild(tarjeta);

//     }

// }

// function mostrarModalCrear() {
//     const boton = document.getElementById('crearProyecto');

//     boton.addEventListener('click', function() {
//         const modalCrear = document.getElementById('modalCrear');

//         modalCrear.style.display = 'flex';
//     });
    
// }


// // Crear proyecto

// function crearProyecto() {

//     const nombre = prompt("Escribe el nombre del nuevo proyecto:");

//     if (nombre.trim() !== "") {

//         const nuevoProyecto = {

//             id: Date.now(),
//             nombre: nombre,

//         };

//         proyectos.push(nuevoProyecto);

//         guardarProyectos();

//         mostrarProyectos();

//     }

//     // if (nombre.trim() !== "") {
        
//     // }

// }

// function abrirProyecto(id) {

//     const proyecto = proyectos.find(function(p) {
//         return p.id === id;
//     });

//     if (!proyecto) return;

//     document.getElementById("pantallaInicio")
//         .classList.add("oculto");

//     document.getElementById("pantallaProyecto")
//         .classList.remove("oculto");

//     document.getElementById("nombreProyecto")
//         .textContent = proyecto.nombre;

//     document.getElementById("descripcionProyecto")
//         .textContent = "Bienvenido al proyecto " + proyecto.nombre;

// }


// // Eliminar proyecto

// function eliminarProyecto(id) {

//     const confirmar = confirm(
//         "¿Seguro que quieres eliminar este proyecto?"
//     );

//     if (confirmar) {

//         proyectos = proyectos.filter(function(p) {
//             return p.id !== id;
//         });

//         guardarProyectos();

//         mostrarProyectos();

//     }

// }


// // Cargar proyectos al iniciar

// mostrarProyectos();

// function abrirProyecto(id) {
//     window.location.href = "/tablero?id=" + id;
// }

// // Mostrar los proyectos en la pantalla principal

// if (document.getElementById("listaProyectos")) {
//     mostrarProyectos();
// }

// // Mostrar el nombre del proyecto seleccionado

// if (document.getElementById("nombreProyecto")) {

//     const parametros = new URLSearchParams(window.location.search);

//     const id = Number(parametros.get("id"));

//     const proyecto = proyectos.find(p => p.id === id);

//     if (proyecto) {
//         document.getElementById("nombreProyecto").textContent = proyecto.nombre;
//     }
// }

// function crearTarea() {

//     let nombre = prompt("Escribe el nombre de la tarea: ");

//     if (nombre !== "") {

//         const tarea = document.createElement("div");

//         tarea.className = "tarjetaTarea";
//         tarea.textContent = nombre;

//         document.getElementById("porHacer").appendChild(tarea);
//     }
// }

// function guardarTarea() {

// }

document.addEventListener('DOMContentLoaded', function() {
    const botonCrear = document.getElementById('crearProyecto')
    const botonesEliminar = document.querySelectorAll('.botonEliminarProyecto');

    const botonUsuarios = document.querySelector('button[data-modal-target]');
    const botonSalirUsuarios = document.getElementById('botonSalirUsuarios');

    botonUsuarios.addEventListener('click', function() {
        const modalUsuarios = document.getElementById('modalUsuarios');

        modalUsuarios.classList.remove('hidden');
    })

    botonSalirUsuarios.addEventListener('click', function() {
        const modalUsuarios = document.getElementById('modalUsuarios');

        modalUsuarios.classList.add('hidden');
    })

    botonCrear.addEventListener('click', function() {
        const nombre = prompt("Escribe el nombre del nuevo proyecto:");

        if (nombre.trim() !== "") {
            llamarStore(botonCrear.dataset.ruta, nombre);
        }  
    })

    botonesEliminar.forEach(boton => {
        boton.addEventListener('click', function() {
            let input = confirm("¿Quieres eliminar este proyecto?");

            if (input) {
                llamarDestroy(boton.dataset.ruta);
            }
        })
    })
    
    async function llamarStore(ruta, nombre) {
        const respuestaStore = await fetch(ruta, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({nombre: nombre})
        })

        if(!respuestaStore.ok) {
            throw new Error('Error al crear el proyecto');
        }

        window.location.reload();
    }

    async function llamarDestroy(ruta) {
        const respuestaDelete = await fetch(ruta, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
        });

        if(!respuestaDelete.ok) {
            throw new Error('Error al eliminar el proyecto');
        }

        window.location.reload();
    }
})
>>>>>>> origin/main
