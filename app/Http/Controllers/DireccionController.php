<?php

namespace App\Http\Controllers;

use App\Models\Direccion;
use App\Models\Municipio;
use Illuminate\Http\Request;

class DireccionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $direcciones=direccion::all();
        return view ("direcciones.index", compact("direcciones"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $municipios=Municipio::all();
        return view("direcciones.create",compact('municipios'));
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'calle' => 'required',
            'numero' => 'required',
            'id_muni' => 'required',
            
        ]);
        Direccion::create($request->all());
        return redirect()->route("direcciones.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Direccion $direccion)
    {
        //

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Direccion $direccion)
    {
        //

        $municipios = Municipio::all();
        return view("direcciones.edit", compact("direccion", "municipios"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Direccion $direccion)
    {
        //
            $request->validate([
            'calle' => 'required',
            'numero' => 'required',
            'id_muni' => 'required',
            
        ]);
        
        $direccion->update($request->all());
        return redirect()->route("direcciones.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Direccion $direccion)
    {
        //
        $direccion->delete();
        return redirect()->route("direcciones.index");
    }
}
