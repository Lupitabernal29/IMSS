<?php

namespace App\Http\Controllers;

use App\Models\Especialidad;
use Illuminate\Http\Request;

class EspecialidadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
         $especialidades = Especialidad::all();
        return view("especialidades.index", compact("especialidades"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view ("especialidades.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
         $request->validate([
            'especialidad' => 'required',]);
        Especialidad::create($request->all());
    return redirect()->route("especialidades.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Especialidad $especialidad)
    {
        //

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Especialidad $especialidad)
    {
        //
        return view("especialidades.edit", compact("especialidad"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Especialidad $especialidad)
    {
        //
            $request->validate([
            'especialidad' => 'required',]);

            $especialidad->update($request->all());
            return redirect()->route("especialidades.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) 
{
    // Buscamos por tu columna específica
            $especialidad = Especialidad::where('id_especialidad', $id)->first();
            
            if($especialidad){
                $especialidad->delete();
            }

            return redirect()->route("especialidades.index");
        }
}
