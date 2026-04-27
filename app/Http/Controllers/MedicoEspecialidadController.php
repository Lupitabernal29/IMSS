<?php

namespace App\Http\Controllers;

use App\Models\MedicoEspecialidad;
use App\Models\Especialidad;
use App\Models\Medico;
use Illuminate\Http\Request;

class MedicoEspecialidadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $medicoespecialidades = MedicoEspecialidad::all();
        return view("medicoespecialidades.index", compact("medicoespecialidades"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $medicos=Medico::all();
        $especialidades=Especialidad::all();
        return view ("medicoespecialidades.create", compact("medicos","especialidades"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
                $request->validate([
                'id_medico' => 'required',
                'id_especialidad' => 'required',
            ]);
            MedicoEspecialidad::create($request->all());
            return redirect()->route("medicoespecialidades.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(MedicoEspecialidad $medicoEspecialidad)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MedicoEspecialidad $medicoEspecialidad)
    {
        //
         $medicos=Medico::all();
        $especialidades=Especialidad::all();
        return view("medicoespecialidades.edit", compact("medicoEspecialidad","medicos","especialidades"));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MedicoEspecialidad $medicoEspecialidad)
    {
        //
             $request->validate([
            'id_medico' => 'required',
            'id_especialidad' => 'required',
        ]);
        $medicoEspecialidad-> update($request->all());
        return redirect()->route("medicoespecialidades.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MedicoEspecialidad $medicoEspecialidad)
    {
        //
         $medicoEspecialidad->delete();
        return redirect()->route("medicoespecialidades.index");
    }
}
