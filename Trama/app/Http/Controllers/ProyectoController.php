<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
<<<<<<< HEAD
use App\Models\Tarea;
use App\Models\Usuario;
=======
use App\Models\Tiene;
>>>>>>> origin/main
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProyectoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $proyectos = Proyecto::all();
        $tiene = Tiene::all();

        // $query = Proyecto::query();

        // if($request->has('search')){
        //     $query->where('nombre', 'like', '%' . $request->input('search') . '%');
        // }

        // $proyectos = $query->orderBy('nombre', 'asc')->get();

<<<<<<< HEAD
        return view('layouts.index', compact('proyectos', 'request'));
=======
        // return view('layouts.main', compact('proyectos', 'request'));
        return view('index', compact('proyectos', 'tiene'));
>>>>>>> origin/main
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

        $tiene = new Tiene();

        $tiene->id_usuario = Auth::user()->id;
        $tiene->id_proyecto = $proyecto->id;
        $tiene->id_rol = 1;

        $tiene->save();

        return redirect()->route('proyecto.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Proyecto $proyectos)
    {
<<<<<<< HEAD

    $tareas = Tarea::where('id_proyecto', $proyecto->id)
        ->where('id_usuario_asignado', Auth::id())
        ->get();

    $usuarios = Usuario::all();

    return view('layouts.tablero', compact('proyecto', 'tareas', 'usuarios'))->render();
=======
        //
        $tiene = new Tiene();
        $usuario = Auth::user();

        if ($tiene->id_proyecto === $proyectos->id && $tiene->id_usuario === $usuario->id) {
            return view('index', compact('proyectos'));
        } else {
            return redirect()->route('proyecto.index');
        }
>>>>>>> origin/main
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
        Tiene::where('id_proyecto', $proyecto->id)->delete();
        $proyecto->delete();
        // return redirect()->route('/');
    }
}
