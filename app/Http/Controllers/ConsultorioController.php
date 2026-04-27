<?php

namespace App\Http\Controllers;

use App\Models\Consultorio;
use App\Models\Unidad;
use App\Models\Especialidad;
use Illuminate\Http\Request;

class ConsultorioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $consultorios = Consultorio::all();
        return view ("consultorios.index", compact("consultorios"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $especialidades=Especialidad::all();
        $unidades=Unidad::all();
        return view ("consultorios.create",compact("especialidades", "unidades"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
         $request->validate([
            'numero' => 'required',
            'id_unidad' => 'required',
            'id_especialidad' => 'required'
        ]);
        Consultorio::create($request->all());
        return redirect()->route("consultorios.index");

    }

    /**
     * Display the specified resource.
     */
    public function show(Consultorio $consultorio)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Consultorio $consultorio)
    {
        //
         $especialidades=Especialidad::all();
        $unidades=Unidad::all();

    
        return view("consultorios.edit", compact("consultorio","especialidades", "unidades"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Consultorio $consultorio)
    {
        //
         $request->validate([
            'numero' => 'required',
            'id_unidad' => 'required',
            'id_especialidad' => 'required'
        ]);
        $consultorio->update($request->all());
        return redirect()->route("consultorios.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Consultorio $consultorio)
    {
        //
         $consultorio->delete();
        return redirect()->route("consultorios.index");
    }
}
