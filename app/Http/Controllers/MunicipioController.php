<?php

namespace App\Http\Controllers;

use App\Models\Municipio;
use Illuminate\Http\Request;

class MunicipioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $municipios = Municipio:: all();
        return view ("municipios.index", compact("municipios"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("municipios.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'nombre'=>'required',
        ]);
        Municipio::create($request->all());
        return redirect ()-> route("municipios.index"); 
    }

    /**
     * Display the specified resource.
     */
    public function show(Municipio $municipio)
    {
        //

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Municipio $municipio)
    {
        //
        
        return view("municipios.edit", compact("municipio"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Municipio $municipio)
    {
        //
         $request->validate([
            'nombre'=>'required',
        ]);
        $municipio->update($request->all());
        return redirect ()-> route("municipios.index"); 

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Municipio $municipio)
    {
        //
        $municipio->delete();
        return redirect()->route("municipios.index");
    }
}
