@extends('layouts.main')

@section('content')
    <div class="perfil">
        <div class="panelPerfil w-full max-w-sm bg-neutral-primary-soft p-6 border border-default rounded-base shadow-xs">
            <h5 class="text-xl font-semibold text-heading mb-6">Perfil</h5>
            <div class="mb-4">
                <h2><span class="textoNegrita">Nombre:</span> {{ Auth::user()->nombre }}</h2>
            </div>
            <div class="mb-4">
                <h2><span class="textoNegrita">Apellido:</span> {{ Auth::user()->apellido }}</h2>
            </div>
            <div class="mb-4">
                <h2><span class="textoNegrita">Email:</span> {{ Auth::user()->email }}</h2>
            </div>
            <div class="mb-4">
                <a href="{{ route('/') }}"><button class="CTA">Volver</button></a>
                <a href="{{ route('logout') }}" ><button class="urgencia">Cerrar sesión</button></a>
            </div>

        </div>
    </div>
@endsection
