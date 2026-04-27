<?php

namespace App\Http\Controllers;

use App\Models\BloqueHorario;
use Illuminate\Http\Request;

class BloqueHorarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // 
        $bloques = BloqueHorario:: all();
        return view ("bloques.index", compact("bloques"));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("bloques.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
         $request->validate([

            'hora_inicio' => 'required',
            'hora_fin' => 'required',

            
        ]);
        BloqueHorario::create($request->all());
        return redirect()->route("bloques.index");

    }

    /**
     * Display the specified resource.
     */
    public function show(BloqueHorario $bloqueHorario)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BloqueHorario $bloqueHorario)
    {
        //

        return view("bloques.edit", compact("bloqueHorario"));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BloqueHorario $bloqueHorario)
    {
        //
            $request->validate([
            'hora_inicio' => 'required',
            'hora_fin' => 'required',

            
        ]);
        $bloqueHorario->update ($request->all());
        return redirect()->route("bloques.index");

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BloqueHorario $bloqueHorario)
    {
        //
         $bloqueHorario->delete();
        return redirect()->route("bloques.index");

    }
}
