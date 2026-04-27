<?php

namespace App\Http\Controllers;

use App\Models\Medico;
use App\Models\Turno;
use App\Models\Unidad;
use Illuminate\Http\Request;

class MedicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
         $medicos = Medico::all();
        return view("medicos.index", compact("medicos"));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $turnos=Turno::all();
        $unidades=Unidad::all();
        return view("medicos.create", compact("turnos","unidades"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
         $request->validate([
            'nombre' => 'required',
            'apellido_paterno' => 'required',
            'apellido_materno' => 'required',
            'id_turno' => 'required',
            'id_unidad' => 'required',
            
        ]);
        Medico::create($request->all());
        return redirect()->route("medicos.index");
    }


    /**
     * Display the specified resource.
     */
    public function show(Medico $medico)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Medico $medico)
    {
        //
        $turnos=Turno::all();
        $unidades=Unidad::all();
        return view("medicos.edit",compact("medico","turnos","unidades"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Medico $medico)
    {
        //
                 $request->validate([
                'nombre' => 'required',
                'apellido_paterno' => 'required',
                'apellido_materno' => 'required',
                'id_turno' => 'required',
                'id_unidad' => 'required',
                
            ]);
            $medico->update($request->all());
            return redirect()->route("medicos.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medico $medico)
    {
        //
         $medico->delete();
        return redirect()->route("medicos.index");
    }
}
