<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Tarea;
<<<<<<< HEAD
=======
use App\Models\Tiene;
use App\Models\Tipo;
>>>>>>> origin/main
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TareaController extends Controller
{
<<<<<<< HEAD
    public function index()
=======
    /**
     * Display a listing of the resource.
     */
    public function index(Proyecto $proyecto)
>>>>>>> origin/main
    {
        //
        $tareas = Tarea::where('id_proyecto', $proyecto->id)->get();
        $tiene = Tiene::where('id_proyecto', $proyecto->id)->get();
        $usuarios = Usuario::all();
        $tipos = Tipo::all();

        return view('tablero', compact('tareas', 'proyecto', 'usuarios', 'tiene', 'tipos'));
    }

    public function create()
    {
        //
    }

<<<<<<< HEAD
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


=======
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //

        $tarea = new Tarea();
        $tarea->nombre = $request->input('nombre');
        $tarea->descripcion = $request->input('descripcion');
        $tarea->fecha_inicio = $request->input('fecha_inicio');
        $tarea->fecha_fin = $request->input('fecha_fin');
        $tarea->id_proyecto = $request->input('id_proyecto');
        $tarea->id_usuario_creador = Auth::user()->id;
        $tarea->id_tipo = 1;
        $tarea->id_estado = 1;
        $tarea->save();

        $proyecto = Proyecto::where('id', $request->input('id_proyecto'))->first();
        // return redirect()->route('proyecto.index');
        return redirect()->route('tablero.index', $proyecto);
>>>>>>> origin/main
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
<<<<<<< HEAD
        if ($tarea->id_usuario_asignado != Auth::id()) {
        abort(403);
    }

    $request->validate([
        'id_estado' => 'required|exists:estados,id',
    ]);

    $tarea->id_estado = $request->input('id_estado');
    $tarea->save();

    return response()->json(['ok' => true]);
=======
        //
        if ($tarea->id_usuario_asignado != Auth::id()) {
            abort(403);
        }

        $request->validate([
            'id_estado' => 'required|exists:estados,id',
        ]);

        $tarea->id_estado = $request->input('id_estado');
        $tarea->save();

        return response()->json(['ok' => true]);
>>>>>>> origin/main
    }

    public function destroy(Tarea $tarea)
    {
        //
    }
}