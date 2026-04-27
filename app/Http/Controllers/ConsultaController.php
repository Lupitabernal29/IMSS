<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use App\Models\Cita;
use Illuminate\Http\Request;

class ConsultaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
         $consultas = Consulta::all();
        return view("consultas.index", compact("consultas"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $citas=Cita::all();
         return view("consultas.create", compact("citas"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
         $request->validate([
            'id_cita' => 'required',
            'diagnostico' => 'required',
            'tratamiento' => 'required',]);
        Consulta::create($request->all());
        return redirect()->route("consultas.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Consulta $consulta)
    {
        //

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Consulta $consulta)
    {
        //
     $citas = Cita::all();
        return view("consultas.edit", compact("consulta","citas"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Consulta $consulta)
    {
        //
                 $request->validate([
                    'id_cita' => 'required',
                'diagnostico' => 'required',
                'tratamiento' => 'required',
                ]);
             $consulta->update($request->all());
            return redirect()->route("consultas.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Consulta $consulta)
    {
        //
        $consulta->delete();
        return redirect()->route("consultas.index");
    }
}
