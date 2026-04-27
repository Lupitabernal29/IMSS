<?php

namespace App\Http\Controllers;

use App\Models\DisponibilidadMedico;
use App\Models\BloqueHorario;
use App\Models\Dia;
use App\Models\Medico;


use Illuminate\Http\Request;

class DisponibilidadMedicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $disponibilidades =DisponibilidadMedico:: all();
        return view ("disponibilidades.index", compact("disponibilidades"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $bloquehorarios=BloqueHorario::all();
        $dias=Dia::all();
        $medicos=Medico::all();
        return view("disponibilidades.create", compact( "bloquehorarios","dias", "medicos"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
             $request->validate([
                'id_medico' => 'required',
                'id_dia' => 'required',
                'id_bloque' => 'required',

            ]);
            DisponibilidadMedico::create($request->all());
            return redirect()->route("disponibilidades.index");

    }

    /**
     * Display the specified resource.
     */
    public function show(DisponibilidadMedico $disponibilidadMedico)
    {
        //


    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DisponibilidadMedico $disponibilidadMedico)
    {
        //
        $bloquehorarios=BloqueHorario::all();
        $dias=Dia::all();
        $medicos=Medico::all();
        return view ("disponibilidades.edit", compact("disponibilidadMedico", "bloquehorarios","dias", "medicos"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DisponibilidadMedico $disponibilidadMedico)
    {
        //
             $request->validate([
                'id_medico' => 'required',
                'id_dia' => 'required',
                'id_bloque' => 'required',

            ]);
            $disponibilidadMedico->update($request->all());
            return redirect()->route("disponibilidades.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DisponibilidadMedico $disponibilidadMedico)
    {
        //
                $disponibilidadMedico->delete();
             return redirect()->route("disponibilidades.index");
    }
}
