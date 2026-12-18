<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Tarea;
use App\Models\Tiene;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TareaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Proyecto $proyecto)
    {
        //
        $tareas = Tarea::where('id_proyecto', $proyecto->id)->get();
        $tiene = Tiene::where('id_proyecto', $proyecto->id)->get();
        $usuarios = Usuario::all();

        return view('tablero', compact('tareas', 'proyecto', 'usuarios', 'tiene'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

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
        // return redirect()->route('proyecto.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tarea $tarea)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tarea $tarea)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tarea $tarea)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tarea $tarea)
    {
        //
    }
}
