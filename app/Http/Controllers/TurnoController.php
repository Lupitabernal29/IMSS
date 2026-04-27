<?php

namespace App\Http\Controllers;

use App\Models\Turno;
use Illuminate\Http\Request;

class TurnoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $turnos = Turno::all();
        return view("turnos.index", compact("turnos"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view ("turnos.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
         $request->validate([
            'turno' => 'required',
            'hora_inicio' => 'required',
            'hora_fin' => 'required',

            
        ]);
        Turno::create($request->all());
        return redirect()->route("turnos.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Turno $turno)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Turno $turno)
    {
        //
        return view("turnos.edit", compact("turno"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Turno $turno)
    {
        //
             $request->validate([
            'turno' => 'required',
            'hora_inicio' => 'required',
            'hora_fin' => 'required'
            
        ]);
        $turno->update($request->all());
        return redirect()->route("turnos.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Turno $turno)
    {
        //
        $turno->delete();
        return redirect()->route("turnos.index");
    }
}
