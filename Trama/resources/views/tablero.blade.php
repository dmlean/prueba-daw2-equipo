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

    @php
        use App\Models\Tipo;
        use App\Models\Roles;
        use App\Models\Usuario;
        use App\Models\Tiene;

        $tipos = Tipo::all();
        $usuarios = Usuario::all();
        $rolUsuario = Tiene::where('id_usuario', Auth::user()->id)
            ->where('id_proyecto', $proyecto->id)
            ->value('id_rol');

        $nombreRolUsuario = Roles::where('id', $rolUsuario)->value('nombre');
    @endphp

    <section id="pantallaProyecto">

        <a href="{{ route('/') }}">← Volver a proyectos</a>

        <p class="titulo">TABLA DE TAREAS</p>

        <h1>{{ $proyecto->nombre }}</h1>

        @if ($errors->any())
            <div style="color: red;">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @include('auth.errors')

        {{-- <div style="display: flex; justify-content: space-between">
            <form action="{{ route('tarea.store') }}" method="POST">
                @csrf

                <input type="hidden" name="id_proyecto" value="{{ $proyecto->id }}">

                <input type="text" name="nombre" placeholder="Nombre de la tarea" required>

                <label>Asignar a:</label>

                <select name="id_usuario_asignado" required>
                    <option value="" disabled selected>Elige un usuario</option>
                    @foreach ($usuarios as $usuario)
                        @foreach ($tiene as $tieneUsuarioId)
                            @if ($tieneUsuarioId->id_usuario == $usuario->id)
                                <option value="{{ $usuario->id }}">
                                    {{ $usuario->nombre . ' ' . $usuario->apellido }}
                                </option>
                            @endif
                        @endforeach
                    @endforeach
                </select>

                <label>Fecha de inicio:</label>
                <input type="date" name="fecha_inicio" required>

                <label>Fecha de fin:</label>
                <input type="date" name="fecha_fin">

                <button type="submit">+ Crear Tarea</button>

            </form>

            
        </div> --}}
        <div style="display: flex; justify-content: space-between;">
            <button id="botonCrearTarea" class="CTA">+ Crear Tarea</button>
            <div>
                @if ($nombreRolUsuario == 'Administrador')
                    <button data-modal-target="modalUsuarios" data-modal-toggle="modalUsuarios" type="button" class="CTA">+
                        Añadir usuarios</button>
                @endif
                <button id="botonMiembros" type="button">Ver usuarios</button>
            </div>
        </div>

        <div id="modalTareas"
            class="hidden w-full max-w-sm bg-neutral-primary-soft justify-center items-center p-6 border border-default rounded-base shadow-xs">

            <form method="POST" action="{{ route('tarea.store') }}" class="max-w-sm mx-auto space-y-4">
                @csrf
                <div>
                    <label for="nombre" class="block mb-2.5 text-sm font-medium text-heading">Nombre</label>
                    <input type="text" name="nombre" id="nombre"
                        class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-4 focus:ring-brand-medium block w-full px-2.5 py-2 shadow-xs placeholder:text-body"
                        required />
                </div>
                <div>
                    <label for="descripcion" class="block mb-2.5 text-sm font-medium text-heading">Descripcion</label>
                    <input type="text" name="descripcion" id="descripcion"
                        class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-4 focus:ring-brand-medium block w-full px-3 py-2.5 shadow-xs placeholder:text-body" />
                </div>
                <div>
                    <label>Fecha de inicio:</label>
                    <input type="date" name="fecha_inicio">
                </div>
                <div>
                    <label>Fecha de fin:</label>
                    <input type="date" name="fecha_fin">
                </div>
                <div>
                    <label for="tipo">Tipo</label>
                    <select id="tipo" name="tipo">
                        <option value="" disabled selected>Elige un tipo</option>
                        @foreach ($tipos as $tipo)
                            <option value="{{ $tipo->id }}">
                                {{ $tipo->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <input type="hidden" name="id_proyecto" value="{{ $proyecto->id }}">
                @if ($nombreRolUsuario == 'Administrador')
                    <label for="usuario_asignado">Asignar tarea a:</label>
                    <select id="usuario_asignado" name="usuario_asignado">
                        <option value="" disabled selected>Elige un usuario</option>
                        @foreach ($usuarios as $usuario)
                            @foreach ($tiene as $tieneUsuarios)
                                @if ((int) $tieneUsuarios->id_usuario === $usuario->id)
                                    <option value="{{ $usuario->id }}">
                                        {{ $usuario->nombre . ' ' . $usuario->apellido }}
                                    </option>
                                @endif
                            @endforeach
                        @endforeach
                    </select>
                @else
                    <label for="usuario_asignado">Asignarme la tarea</label>
                    <input type="checkbox" id="usuario_asignado" name="usuario_asignado" value="{{ Auth::user()->id }}">
                @endif
                <div>
                    <button type="submit" class="CTA">Crear tarea</button>
                    <button type="button" id="botonSalirTarea">Salir</button>
                </div>
            </form>

        </div>

        <div id="modalUsuarios"
            class="hidden w-full max-w-sm bg-neutral-primary-soft justify-center items-center p-6 border border-default rounded-base shadow-xs">

            <form method="POST" action="{{ route('tiene.store') }}" class="max-w-sm mx-auto space-y-4">
                @csrf
                <input type="hidden" name="id_proyecto" value="{{ $proyecto->id }}">
                <div>
                    <label for="nombre" class="block mb-2.5 text-sm font-medium text-heading">Nombre</label>
                    <input type="text" name="nombre" id="nombre"
                        class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-4 focus:ring-brand-medium block w-full px-2.5 py-2 shadow-xs placeholder:text-body"
                        required />
                </div>
                <div>
                    <label for="email" class="block mb-2.5 text-sm font-medium text-heading">Email</label>
                    <input type="email" name="email" id="email"
                        class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-4 focus:ring-brand-medium block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                        required />
                </div>
                <button type="submit" class="CTA">Añadir usuario al proyecto</button>
                <button type="button" id="botonSalirUsuarios">Salir</button>
            </form>

        </div>

        <div id="modalMiembros"
            class="hidden w-full max-w-sm bg-neutral-primary-soft justify-center items-center p-6 border border-default rounded-base shadow-xs">
            @foreach ($usuarios as $usuario)
                @foreach ($tiene as $tieneUsuarioId)
                    @if ($tieneUsuarioId->id_usuario == $usuario->id)
                        <div>
                            <h2>{{ $usuario->nombre . ' ' . $usuario->apellido }}</h2>
                            @if ($nombreRolUsuario == 'Administrador' && (int) $tieneUsuarioId->id_usuario !== Auth::user()->id)
                                <form
                                    action="{{ route('tablero.destroy', ['id_usuario' => $tieneUsuarioId->id_usuario, 'id_proyecto' => $proyecto->id]) }}"
                                    method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="urgencia" type="submit">Quitar</button>
                                </form>
                            @endif
                        </div>
                    @endif
                @endforeach
            @endforeach
            <button id="botonSalirMiembros" class="CTA">Salir</button>
        </div>

        @foreach ($tareas as $tarea)
            <div id="{{ $tarea->id }}"
                class="modalEditarTarea hidden w-full max-w-sm bg-neutral-primary-soft justify-center items-center p-6 border border-default rounded-base shadow-xs">

                <form method="POST" action="{{ route('tarea.update', $tarea) }}" class="max-w-sm mx-auto space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="nombre" class="block mb-2.5 text-sm font-medium text-heading">Nombre</label>
                        <input type="text" name="nombre" id="nombre"
                            class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-4 focus:ring-brand-medium block w-full px-2.5 py-2 shadow-xs placeholder:text-body"
                            required value="{{ $tarea->nombre }}"
                            @if ($nombreRolUsuario == 'Miembro' && (int) $tarea->id_usuario_asignado !== Auth::user()->id)
                                disabled
                            @endif>
                    </div>
                    <div>
                        <label for="descripcion" class="block mb-2.5 text-sm font-medium text-heading">Descripcion</label>
                        <input type="text" name="descripcion" id="descripcion"
                            class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-4 focus:ring-brand-medium block w-full px-3 py-2.5 shadow-xs placeholder:text-body" 
                            value="{{ $tarea->descripcion }}"
                            @if ($nombreRolUsuario == 'Miembro' && (int) $tarea->id_usuario_asignado !== Auth::user()->id)
                                disabled
                            @endif/>
                    </div>
                    <div>
                        <label>Fecha de inicio:</label>
                        <input type="date" name="fecha_inicio" value="{{ $tarea->fecha_inicio }}">
                    </div>
                    <div>
                        <label>Fecha de fin:</label>
                        <input type="date" name="fecha_fin" value="{{ $tarea->fecha_fin }}">
                    </div>
                    <div>
                        <label for="tipo">Tipo</label>
                        <select id="tipo" name="tipo"
                            @if ($nombreRolUsuario == 'Miembro' && (int) $tarea->id_usuario_asignado !== Auth::user()->id)
                                disabled
                            @endif>
                            <option value="" disabled>Elige un tipo</option>
                            @foreach ($tipos as $tipo)
                                <option value="{{ $tipo->id }}"
                                    @if((int)$tarea->id_tipo == (int)$tipo->id)
                                        selected
                                    @endif>
                                    {{ $tipo->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <input type="hidden" name="id_proyecto" value="{{ $proyecto->id }}">
                    @if ($nombreRolUsuario == 'Administrador')
                        <label for="usuario_asignado">Asignar tarea a:</label>
                        <select id="usuario_asignado" name="usuario_asignado">
                            <option value="" disabled selected>Elige un usuario</option>
                            @foreach ($usuarios as $usuario)
                                @foreach ($tiene as $tieneUsuarios)
                                    @if ((int) $tieneUsuarios->id_usuario === $usuario->id)
                                        <option value="{{ $usuario->id }}"
                                            @if ((int)$tarea->id_usuario_asignado == $usuario->id)
                                                selected
                                            @endif>
                                            {{ $usuario->nombre . ' ' . $usuario->apellido }}
                                        </option>
                                    @endif
                                @endforeach
                            @endforeach
                        </select>
                    @else
                        <label for="usuario_asignado">Asignarme la tarea</label>
                        <input type="checkbox" id="usuario_asignado" name="usuario_asignado" value="{{ Auth::user()->id }}" 
                        @isset($tarea->id_usuario_asignado)
                            checked
                        @endisset>
                    @endif
                    <div>
                        <button type="submit" class="CTA">Editar tarea</button>
                        <button type="button" class="botonSalirEditar">Salir</button>
                    </div>
                </form>

            </div>
        @endforeach

        <div class="tablero">

            <div class="columna">
                <h3>Por Hacer</h3>

                <div id="porHacer">
                    @foreach ($tareas as $tarea)
                        @if ($tarea->id_estado == 1)
                            <div class="tarjetaTarea" id="{{ $tarea->id }}" draggable="true">
                                <h1 style="font-size: x-large">{{ $tarea->nombre }}</h1>
                                <div style="border: 1px solid black; border-radius: 8px; padding: 1rem">
                                    {{ $tarea->descripcion }}
                                </div>
                                @foreach ($usuarios as $usuario)
                                    @if ((int)$tarea->id_usuario_creador == (int) $usuario->id)
                                        <p>Creado por:
                                            <span
                                                class="textoNegrita">{{ $usuario->nombre . ' ' . $usuario->apellido }}
                                            </span>
                                        </p>
                                    @endif
                                @endforeach
                                @isset($tarea->id_usuario_asignado)
                                    <p>Asignado a <span
                                            class="textoNegrita">{{ Usuario::find($tarea->id_usuario_asignado)->nombre . ' ' . Usuario::find($tarea->id_usuario_asignado)->apellido }}</span>
                                    </p>
                                @else
                                    <p class="textoNegrita">No esta asignado a nadie</p>
                                @endisset
                                <p><span class="textoNegrita">Tipo: </span>{{ Tipo::find($tarea->id_tipo)->nombre }}</p>
                                <p><span class="textoNegrita">Inicio: </span>{{ $tarea->fecha_inicio }}</p>
                                <p><span class="textoNegrita">Fin: </span>{{ $tarea->fecha_fin }}</p>
                                @if ($nombreRolUsuario == 'Administrador' || 
                                    (int) $tarea->id_usuario_creador === Auth::user()->id || !$tarea->id_usuario_asignado)
                                    <div class="opciones">
                                        <button class="editarTarea" data-tarea="{{ $tarea->id }}" type="button">Editar</button>
                                        <button class="eliminarTarea" type="submit"
                                            data-ruta="{{ route('tarea.destroy', $tarea->id) }}">Eliminar</button>
                                    </div>
                                @endif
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
                                <h1 style="font-size: x-large">{{ $tarea->nombre }}</h1>
                                <div style="border: 1px solid black; border-radius: 8px; padding: 1rem">
                                    {{ $tarea->descripcion }}
                                </div>
                                @foreach ($usuarios as $usuario)
                                    @if ((int)$tarea->id_usuario_creador == (int) $usuario->id)
                                        <p>Creado por:
                                        <span
                                            class="textoNegrita">{{ $usuario->nombre . ' ' . $usuario->apellido }}
                                        </span>
                                    </p>
                                    @endif
                                @endforeach
                                @isset($tarea->id_usuario_asignado)
                                    <p>Asignado a 
                                        <span
                                            class="textoNegrita">{{ Usuario::find($tarea->id_usuario_asignado)->nombre . ' ' . Usuario::find($tarea->id_usuario_asignado)->apellido }}
                                        </span>
                                    </p>
                                @else
                                    <p class="textoNegrita">No esta asignado a nadie</p>
                                @endisset
                                <p><span class="textoNegrita">Tipo: </span>{{ Tipo::find($tarea->id_tipo)->nombre }}</p>
                                <p><span class="textoNegrita">Inicio: </span>{{ $tarea->fecha_inicio }}</p>
                                <p><span class="textoNegrita">Fin: </span>{{ $tarea->fecha_fin }}</p>
                                @if ($nombreRolUsuario == 'Administrador' || 
                                    (int) $tarea->id_usuario_creador === Auth::user()->id)
                                    <div class="opciones">
                                        <button class="editarTarea" data-tarea="{{ $tarea->id }}" type="button">Editar</button>
                                        <button id="eliminarTarea" type="button"
                                            data-ruta="{{ route('tarea.destroy', $tarea) }}">Eliminar</button>
                                    </div>
                                @endif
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
                            <div class="tarjetaTarea" id="{{ $tarea->id }}" draggable="false">
                                <h1 style="font-size: x-large">{{ $tarea->nombre }}</h1>
                                <div style="border: 1px solid black; border-radius: 8px; padding: 1rem">
                                    {{ $tarea->descripcion }}
                                </div>
                                @foreach ($usuarios as $usuario)
                                    @if ((int)$tarea->id_usuario_creador == (int) $usuario->id)
                                        <p>Creado por:
                                            <span
                                                class="textoNegrita">{{ $usuario->nombre . ' ' . $usuario->apellido }}
                                            </span>
                                        </p>
                                    @endif
                                @endforeach
                                @isset($tarea->id_usuario_asignado)
                                    <p>Asignado a <span
                                            class="textoNegrita">{{ Usuario::find($tarea->id_usuario_asignado)->nombre . ' ' . Usuario::find($tarea->id_usuario_asignado)->apellido }}</span>
                                    </p>
                                @else
                                    <p class="textoNegrita">No esta asignado a nadie</p>
                                @endisset
                                <p><span class="textoNegrita">Tipo: </span>{{ Tipo::find($tarea->id_tipo)->nombre }}</p>
                                <p><span class="textoNegrita">Inicio: </span>{{ $tarea->fecha_inicio }}</p>
                                <p><span class="textoNegrita">Fin: </span>{{ $tarea->fecha_fin }}</p>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

        </div>

    </section>

    <script src="{{ asset('js/tablero.js') }}"></script>

@endsection
