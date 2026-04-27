<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\BloqueHorario;
use App\Models\Medico;
use App\Models\Consultorio;
use App\Models\DerechoHabiente;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $citas = Cita::all();
        return view("citas.index", compact("citas"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $medicos=Medico::all();
        $derechohabientes=Derechohabiente::all();
        $consultorios=Consultorio::all();
        $bloquehorarios=BloqueHorario::all();
        return view("citas.create", compact("derechohabientes","consultorios", "medicos","bloquehorarios"));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'fecha' => 'required',
            'id_bloque' => 'required',
            'id_medico' => 'required',
            'id_consultorio' => 'required',
            'id_derechohabiente' => 'required',
            
        ]);
        Cita::create($request->all());
        return redirect()->route("citas.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Cita $cita)
    {
        //

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cita $cita)
    {
        //
        $medicos=Medico::all();
        $derechohabientes=Derechohabiente::all();
        $consultorios=Consultorio::all();
        $bloquehorarios=BloqueHorario::all();
        return view("citas.edit", compact("cita", "derechohabientes","consultorios", "medicos","bloquehorarios"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cita $cita)
    {
        //
        $request->validate([
            'fecha' => 'required',
            'id_bloque' => 'required',
            'id_medico' => 'required',
            'id_consultorio' => 'required',
            'id_derechohabiente' => 'required',

            
        ]);
        $cita->update($request->all());
        return redirect()->route("citas.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cita $cita)
    {
        //
        $cita->delete();
        return redirect()->route("citas.index");
    }
}
