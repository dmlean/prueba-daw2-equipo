<?php

namespace App\Http\Controllers;

use App\Models\Tiene;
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
    public function destroy(Tiene $tiene)
    {
        //
    }
}
