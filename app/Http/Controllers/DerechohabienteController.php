<?php

namespace App\Http\Controllers;

use App\Models\Derechohabiente;
use Illuminate\Http\Request;

class DerechohabienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $derechohabientes= Derechohabiente::all();
        return view("derechohabientes.index", compact("derechohabientes"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
 
        return view ("derechohabientes.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request ->validate ([
            'NSS'=>'required',
            'nombre' => 'required',
            'apellido_paterno' => 'required',
            'apellido_materno' => 'required',
            'sexo' => 'required',
            'telefono' => 'required', ]);
            Derechohabiente::create($request->all());
        return redirect()->route("derechohabientes.index");
       

    }

    /**
     * Display the specified resource.
     */
    public function show(Derechohabiente $derechohabiente)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Derechohabiente $derechohabiente)
    {
        //

        return view("derechohabientes.edit", compact("derechohabiente"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Derechohabiente $derechohabiente)
    {
        //
            $request ->validate ([
            'NSS'=>'required',
            'nombre' => 'required',
            'apellido_paterno' => 'required',
            'apellido_materno' => 'required',
            'sexo' => 'required',
            'telefono' => 'required', ]);
        $derechohabiente->update($request->all());
        return redirect()->route("derechohabientes.index");
       

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Derechohabiente $derechohabiente)
    {
        //
         $derechohabiente->delete();
        return redirect()->route("derechohabientes.index");

    }
}
