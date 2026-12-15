@extends('layouts.main')

@section('title', 'Tus proyectos')

@section('content')

<main>

    <p class="titulo">ESPACIO DE TRABAJO</p>
    <p class="proyectos">Tus Proyectos</p>
    <p>Elige un proyecto y sigue con tu trabajo.</p>

    <form action="{{ route('proyecto.store') }}" method="POST">
        @csrf

        <input type="text" name="nombre"
               placeholder="Nombre del proyecto" required>

        <button type="submit" id="crearProyecto">
            + Crear un Proyecto
        </button>
    </form>

    <div class="clases">

        @foreach ($proyectos as $proyecto)

            <div class="tarjeta">

                <h3>{{ $proyecto->nombre }}</h3>

                <hr>

                <div class="acciones">

                    <button class="abrir"
                        onclick="window.location.href='{{ route('proyecto.show', $proyecto->id) }}'">
                        Abrir proyecto
                    </button>

                </div>

            </div>

        @endforeach

    </div>

</main>

@endsection