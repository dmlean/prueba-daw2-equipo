@extends('layouts.main')

@section('title', 'Tus proyectos')

@section('content')

    <main>

        <p class="titulo">ESPACIO DE TRABAJO</p>

        <p class="proyectos">Tus Proyectos</p>

        <p>Elige un proyecto y sigue con tu trabajo.</p>

        {{-- <button id="crearProyecto" onclick="crearProyecto()"> --}}
        <button id="crearProyecto" data-ruta="{{ route('proyecto.store') }}" class="CTA">
            + Crear un Proyecto
        </button>        

        <div class="clases" id="listaProyectos">
            @foreach ($proyectos as $proyecto)
                @foreach ($tiene as $relacionTiene)
                    @if ($relacionTiene->id_usuario == Auth::user()->id && $proyecto->id == $relacionTiene->id_proyecto)
                        <div class="tarjeta">
                            <h2>{{ $proyecto->nombre }}</h2>
                            <div>
                                <p>
                                    <span class="textoNegrita">Rol:</span> 
                                    @if ((int) $relacionTiene->id_rol === 1)
                                        Administrador
                                    @else
                                        Miembro
                                    @endif
                                </p>
                                <div id="botonesTarjeta">
                                    <a href="{{ route('tablero.index', ['proyecto' => $proyecto]) }}"><button class="CTA">Abrir</button></a>
                                    @if ((int) $relacionTiene->id_rol === 1)
                                        <button type="submit" class="botonEliminarProyecto"
                                    data-ruta="{{ route('proyecto.destroy', $proyecto->id) }}">Eliminar</button>
                                    @endif
                                </div>
                            </div>

                        </div>
                    @endif
                @endforeach
            @endforeach
        </div>

    </main>

@endsection
