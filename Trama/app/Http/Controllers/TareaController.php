<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Tarea;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TareaController extends Controller
{
    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(Request $request) {
    $request->validate([
        'nombre' => 'required|string|max:255',
        'id_proyecto' => 'required|exists:proyectos,id',
        'id_usuario_asignado' => 'required|exists:usuarios,id',
        'fecha_inicio' => 'required|date',
        'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
    ]);

    $tarea = new Tarea();

    $tarea->nombre = $request->input('nombre');
    $tarea->id_proyecto = $request->input('id_proyecto');
    $tarea->id_usuario_creado = Auth::id();
    $tarea->id_usuario_asignado = $request->input('id_usuario_asignado');
    $tarea->fecha_inicio = $request->input('fecha_inicio');
    $tarea->fecha_fin = $request->input('fecha_fin');
    $tarea->id_estado = 1;

    $tarea->save();

    return redirect()->route('proyecto.show', $tarea->id_proyecto);


    }

    public function show(Tarea $tarea)
    {
        
    }

    public function edit(Tarea $tarea)
    {
        //
    }

    public function update(Request $request, Tarea $tarea)
    {
        if ($tarea->id_usuario_asignado != Auth::id()) {
        abort(403);
    }

    $request->validate([
        'id_estado' => 'required|exists:estados,id',
    ]);

    $tarea->id_estado = $request->input('id_estado');
    $tarea->save();

    return response()->json(['ok' => true]);
    }

    public function destroy(Tarea $tarea)
    {
        //
    }
}