{{-- @extends('layouts.main')

@section('title', 'Tablero del proyecto')

@section('content')

    <section id="pantallaProyecto">

        <a href="{{ route('/') }}">← Volver a proyectos</a>

        <p class="titulo">TABLA DE TAREAS</p>

        <h1 id="nombreProyecto"></h1>

        <button id="crearTarea" onclick="crearTarea()">
            + Crear Tarea
        </button>

        <div class="tablero">

            <div class="columna">
                <h3>Por Hacer</h3>
                <div id="porHacer"></div>
            </div>

            <div class="columna">
                <h3>En progreso</h3>
                <div id="enProgreso"></div>
            </div>

            <div class="columna">
                <h3>Hecho</h3>
                <div id="hecho"></div>
            </div>

        </div>

    </section>

@endsection --}}
@extends('layouts.main')

@section('title', 'Tablero del proyecto')

@section('content')

<section id="pantallaProyecto">

    <a href="{{ url('/') }}">← Volver a proyectos</a>

    <p class="titulo">TABLA DE TAREAS</p>

    <h1>{{ $proyecto->nombre }}</h1>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('tarea.store') }}" method="POST">
        @csrf

        <input type="hidden" name="id_proyecto" value="{{ $proyecto->id }}">

        <input type="text" name="nombre" placeholder="Nombre de la tarea" required>

        <label>Asignar a:</label>

        <select name="id_usuario_asignado" required>
            @foreach ($usuarios as $usuario)
                <option value="{{ $usuario->id }}">
                    {{ $usuario->nombre }}
                </option>
            @endforeach
        </select>

        <label>Fecha de inicio:</label>
        <input type="date" name="fecha_inicio" required>

        <label>Fecha de fin:</label>
        <input type="date" name="fecha_fin" required>

        <button type="submit">+ Crear Tarea</button>

    </form>

    <div class="tablero">

        <div class="columna">
            <h3>Por Hacer</h3>

            <div id="porHacer">
                @foreach ($tareas as $tarea)
                    @if ($tarea->id_estado == 1)
                        <div class="tarjetaTarea" id="{{ $tarea->id }}" draggable="true">
                            {{ $tarea->nombre }}
                            <p>Inicio: {{ $tarea->fecha_inicio }}</p>
                            <p>Fin: {{ $tarea->fecha_fin }}</p>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="columna">
            <h3>En progreso</h3>

            <div id="enProgreso">
                @foreach ($tareas as $tarea)
                    @if ($tarea->id_estado == 2)
                        <div class="tarjetaTarea" id="{{ $tarea->id }}" draggable="true">
                            {{ $tarea->nombre }}
                            <p>Inicio: {{ $tarea->fecha_inicio }}</p>
                            <p>Fin: {{ $tarea->fecha_fin }}</p>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="columna">
            <h3>Hecho</h3>

            <div id="hecho">
                @foreach ($tareas as $tarea)
                    @if ($tarea->id_estado == 3)
                        <div class="tarjetaTarea" id="{{ $tarea->id }}" draggable="true">
                            {{ $tarea->nombre }}
                            <p>Inicio: {{ $tarea->fecha_inicio }}</p>
                            <p>Fin: {{ $tarea->fecha_fin }}</p>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

    </div>

</section>

@endsection