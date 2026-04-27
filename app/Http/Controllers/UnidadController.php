<?php

namespace App\Http\Controllers;

use App\Models\Unidad;
use App\Models\Tipo;
use App\Models\Direccion;
use Illuminate\Http\Request;

class UnidadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $unidades = Unidad::all();
        return view("unidades.index", compact("unidades"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $tipos=Tipo::all();
        $direcciones=Direccion::all();
        return view("unidades.create",compact('tipos','direcciones'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'nombre' => 'required',
            'id_direccion' => 'required',
            'id_tipo' => 'required',
            
        ]);
        Unidad::create($request->all());
        return redirect()->route("unidades.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Unidad $unidad)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Unidad $unidad)
    {
        //
        $tipos=Tipo::all();
        $direcciones=Direccion::all();
        return view("unidades.edit", compact("unidad","tipos","direcciones"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Unidad $unidad)
    {
        //
            $request->validate([
            'nombre' => 'required',
            'id_direccion' => 'required',
            'id_tipo' => 'required',
            
        ]);
        $unidad ->update($request->all());
        return redirect()->route("unidades.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Unidad $unidad)
    {
        //
        $unidad->delete();
        return redirect()->route("unidades.index");
    }
}
