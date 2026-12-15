<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Tarea;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProyectoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        // $proyectos = Proyecto::all();

        $query = Proyecto::query();

        if($request->has('search')){
            $query->where('nombre', 'like', '%' . $request->input('search') . '%');
        }

        $proyectos = $query->orderBy('nombre', 'asc')->get();

        return view('layouts.index', compact('proyectos', 'request'));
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
        $proyecto = new Proyecto();
        $proyecto->nombre = $request->input('nombre');

        $proyecto->save();
        return redirect()->route('proyecto.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Proyecto $proyecto)
    {

    $tareas = Tarea::where('id_proyecto', $proyecto->id)
        ->where('id_usuario_asignado', Auth::id())
        ->get();

    $usuarios = Usuario::all();

    return view('layouts.tablero', compact('proyecto', 'tareas', 'usuarios'))->render();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Proyecto $proyecto)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Proyecto $proyecto)
    {
        //
        $proyecto->nombre = $request->input('edit-nombre');
        $proyecto->save();

        return redirect()->route('proyecto.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Proyecto $proyecto)
    {
        //
    }
}
