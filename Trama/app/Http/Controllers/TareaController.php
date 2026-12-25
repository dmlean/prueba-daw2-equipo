<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Tarea;
use App\Models\Tiene;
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

        return view('tablero', compact('tareas', 'proyecto', 'tiene'));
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
        if ($request->filled('fecha_inicio')) {
            $tarea->fecha_inicio = $request->input('fecha_inicio');
        } else {
            $tarea->fecha_inicio = now()->toDateString();
        }
        $tarea->fecha_fin = $request->input('fecha_fin');
        $tarea->id_proyecto = $request->input('id_proyecto');
        $tarea->id_usuario_creador = Auth::user()->id;
        $tarea->id_usuario_asignado = $request->input('usuario_asignado');
        $tarea->id_tipo = $request->input('tipo');
        $tarea->id_estado = 1;
        $tarea->save();

        $proyecto = Proyecto::where('id', $request->input('id_proyecto'))->first();
        // return redirect()->route('proyecto.index');
        return redirect()->route('tablero.index', $proyecto);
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
        // if ($tarea->id_usuario_asignado != Auth::id()) {
        //     abort(403);
        // }

        // $request->validate([
        //     'id_estado' => 'required|exists:estados,id',
        // ]);

        // $tarea->id_estado = $request->input('id_estado');
        // $tarea->save();

        // return response()->json(['ok' => true]);

        $tarea = Tarea::find($tarea->id);
        $tarea->nombre = $request->input('nombre');
        $tarea->descripcion = $request->input('descripcion');
        $tarea->fecha_inicio = $request->input('fecha_inicio');
        $tarea->fecha_fin = $request->input('fecha_fin');
        $tarea->id_usuario_asignado = $request->input('usuario_asignado');
        $tarea->id_tipo = $request->input('tipo');

        $tarea->save();

        return redirect()->route('tablero.index', $tarea->id_proyecto);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tarea $tarea)
    {
        //

        Tarea::find($tarea->id)->delete();
    }
}
