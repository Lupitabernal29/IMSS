<?php

namespace App\Http\Controllers;

use App\Models\UnidadEspecialidad;
use App\Models\Unidad;
use App\Models\Especialidad;
use Illuminate\Http\Request;

class UnidadEspecialidadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    $unidadespecialidades = UnidadEspecialidad::all();
    return view("unidadespecialidades.index", compact('unidadespecialidades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $especialidades=Especialidad::all();
        $unidades=Unidad::all();
        return view("unidadespecialidades.create", compact('especialidades', 'unidades') );

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
                 $request->validate([
                'id_unidad' => 'required',
                'id_especialidad' => 'required',
            ]);
            UnidadEspecialidad::create($request->all());
            return redirect()->route("unidadespecialidades.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(UnidadEspecialidad $unidadEspecialidad)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(UnidadEspecialidad $unidadEspecialidad)
    {
        //
        $especialidades=Especialidad::all();
        $unidades=Unidad::all();
        return view("unidadespecialidades.edit" , compact("unidadEspecialidad", "especialidades","unidades"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, UnidadEspecialidad $unidadEspecialidad)
    {
        //
                 $request->validate([
                'id_unidad' => 'required',
                'id_especialidad' => 'required',
            ]);
            $unidadEspecialidad-> update($request->all());
            return redirect()->route("unidadespecialidades.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UnidadEspecialidad $unidadEspecialidad)
    {
        //

        $unidadEspecialidad->delete();
        return redirect()->route("unidadespecialidades.index");

    }
}
