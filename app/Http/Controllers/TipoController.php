<?php

namespace App\Http\Controllers;

use App\Models\Tipo;
use Illuminate\Http\Request;

class TipoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $tipos = Tipo::all();
        return view("tipos.index", compact("tipos"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view ("tipos.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
         $request->validate([
            'tipo' => 'required',
            
        ]);
        Tipo::create($request->all());
        return redirect()->route("tipos.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Tipo $tipo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tipo $tipo)
    {
        //
         return view("tipos.edit", compact("tipo"));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tipo $tipo)
    {
        //
         $request->validate([
        'tipo' => 'required',
            
        ]);
        $tipo->update($request->all());
        return redirect()->route("tipos.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tipo $tipo)
    {
        //
        $tipo->delete();
        return redirect()->route("tipos.index");
    }
}
