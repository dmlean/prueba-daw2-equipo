const botonTarea = document.getElementById('botonCrearTarea');
const botonSalirTarea = document.getElementById('botonSalirTarea');

botonTarea.addEventListener('click', function() {
    const modalTarea = document.getElementById('modalTareas');

    modalTarea.classList.remove('hidden');
});

botonSalirTarea.addEventListener('click', function() {
    const modalTarea = document.getElementById('modalTareas');

    modalTarea.classList.add('hidden');
})

const botonEliminarTarea = document.querySelectorAll('.eliminarTarea');
const botonEditarTarea = document.querySelectorAll('.editarTarea');
const botonSalirEditar = document.querySelectorAll('.botonSalirEditar');

botonEditarTarea.forEach(boton => {
    boton.addEventListener('click', function() {
        const modalesEditar = document.querySelectorAll('.modalEditarTarea');

        modalesEditar.forEach(modal => {
            if(boton.dataset.tarea == modal.id) {
                modal.classList.remove('hidden');
            }
        })
    })
})

botonSalirEditar.forEach(boton => {
    boton.addEventListener('click', function() {
        const modalEditar = document.querySelectorAll('.modalEditarTarea');

        modalEditar.forEach(modal => {
            if(!modal.classList.contains('hidden')) {
                modal.classList.add('hidden');
            }
        })
    })
})

botonEliminarTarea.forEach(boton => {
    boton.addEventListener('click', function() {
        let confirmacion = confirm('Seguro que quieres eliminar esta tarea?');

        if(confirmacion) {
            llamarDestroyTarea(boton.dataset.ruta);
        }
    })
})


const botonMiembros = document.getElementById('botonMiembros');
const botonSalirMiembros = document.getElementById('botonSalirMiembros');

botonMiembros.addEventListener('click', function() {
    const modalMiembros = document.getElementById('modalMiembros');

    modalMiembros.classList.remove('hidden');
})

botonSalirMiembros.addEventListener('click', function() {
    const modalMiembros = document.getElementById('modalMiembros');

    modalMiembros.classList.add('hidden');
})

async function llamarDestroyTarea(ruta) {
    const respuesta = await fetch(ruta, {
        method: 'DELETE',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
    })

    if(!respuesta.ok) {
        throw new Error('Error al eliminar la tarea');
    }

    window.location.reload();
}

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

// const checkbox = document.querySelector('input#id_usuario_asignado');
// const select = document.querySelector('select #id_usuario_asignado');

// select.addEventListener('change', function() {
//     checkbox.checked = false;
// })

// checkbox.addEventListener('change', function(event) {
//     if(event.target.checked) {
//         select.selectedIndex = 0;
//     }
// })

// const botonQuitarMiembro = document.getElementById('botonQuitarMiembro');

// botonQuitarMiembro.addEventListener('click', function() {
//     let resultado = confirm('Seguro que quieres quitar a este miembro del proyecto');

//     if(resultado) {
//         llamarDestroyTiene();
//     }
// })

// async function llamarDestroyTiene() {
//     const respuesta = fetch('/tiene/', {
//         method: 'DELETE',
//         headers: {
//             'Accept': 'application/json',
//             'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
//         },
//     });

//     if(!respuesta.ok) {
//         throw new Error('Error al quitar al usuario');
//     }

//     window.location.reload();
// }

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