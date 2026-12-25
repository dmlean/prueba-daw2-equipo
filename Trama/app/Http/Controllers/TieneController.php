<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Tarea;
use App\Models\Tiene;
use App\Models\Usuario;
use Illuminate\Http\Request;

class TieneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $tiene = Tiene::all();
        return view('index', compact('tiene'));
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
        $tiene = new Tiene();
        $usuario = Usuario::where('nombre', $request->input('nombre'))->where('email', $request->input('email'))->first();

        if($usuario) {
            $tiene->id_usuario = $usuario->id;
            $tiene->id_proyecto = $request->input('id_proyecto');
            $tiene->id_rol = 2;

            $tiene->save();

            $proyecto = Proyecto::where('id', $request->input('id_proyecto'))->first();

            $response = redirect()->route('tablero.index', $proyecto);
        } else {
            session()->flash('error', 'No existe el usuario que buscas');
            $response = redirect()->back()->withInput();
        }

        return $response;
    }

    /**
     * Display the specified resource.
     */
    public function show(Tiene $tiene)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tiene $tiene)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tiene $tiene)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id_usuario, string $id_proyecto)
    {
        //

        $tareas = Tarea::where('id_usuario_asignado', $id_usuario)
        ->where('id_proyecto', $id_proyecto)
        ->get();
        
        foreach($tareas as $tarea) {
            $tarea->id_usuario_asignado = null;
            $tarea->save();
        };

        Tiene::where('id_usuario', $id_usuario)
        ->where('id_proyecto', $id_proyecto)
        ->delete();

        return redirect()->back();
    }
}
