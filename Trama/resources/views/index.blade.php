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

        <div class="clases" id="listaProyectos">
            @foreach ($proyectos as $proyecto)
                <div>
                    <h5>
                        {{ $proyecto->nombre }}
                    </h5>
                    <div id="botonesProyecto">
                        <button class="botonEditar">Editar</button>
                        <button class="botonBorrar">Borrar</button>
                    </div>
                </div>
            @endforeach
        </div>

        <div id="modalCrear" class="w-full max-w-sm bg-neutral-primary-soft p-6 border border-default rounded-base shadow-xs hidden">
            <form action="#">
                <h5 class="text-xl font-semibold text-heading mb-6">Crear Proyecto</h5>
                <div class="mb-4">
                    <label for="email" class="block mb-2.5 text-sm font-medium text-heading">Nombre</label>
                    <input type="email" id="email" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="example@company.com" required />
                </div>
                <button type="submit" class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none w-full mb-3">Login to your account</button>
            </form>
        </div>

    </main>

@endsection
