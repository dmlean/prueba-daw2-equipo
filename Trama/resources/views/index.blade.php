@extends('layouts.main')

@section('title', 'Tus proyectos')

@section('content')

    <main>

        <p class="titulo">ESPACIO DE TRABAJO</p>

        <p class="proyectos">Tus Proyectos</p>

        <p>Elige un proyecto y sigue con tu trabajo.</p>

        {{-- <button id="crearProyecto" onclick="crearProyecto()"> --}}
        <button id="crearProyecto">
            + Crear un Proyecto
        </button>

        <div id="tableroProyectos">
            {{-- <div id="modalCrear" class="w-full max-w-sm bg-neutral-primary-soft p-6 border border-default rounded-base shadow-xs">
                <form action="{{ route('proyecto.store') }}">
                    <div id="encabezadoModal">
                        <h5 class="text-xl font-semibold text-heading mb-6">Creación de proyecto</h5>
                        <a id="cerrarModal">X</a>
                    </div>
                    <div class="mb-4">
                        <label for="email" class="block mb-2.5 text-sm font-medium text-heading">Nombre</label>
                        <input type="email" id="email" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required />
                    </div>
                    <button type="submit" id="botonCrearModal" class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none w-full mb-3">Crear proyecto</button>
                </form>
            </div> --}}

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
                                        <a href="{{ route('tablero') }}"><button>Abrir</button></a>
                                        <button class="botonEliminarProyecto"
                                        data-ruta="{{ route('proyecto.destroy', $proyecto->id) }}">Eliminar</button>
                                    </div>
                                </div>

                            </div>
                        @endif
                    @endforeach
                @endforeach
            </div>
        </div>

    </main>

@endsection
