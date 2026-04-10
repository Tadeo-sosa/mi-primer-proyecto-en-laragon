<?php

namespace App\Http\Controllers;

use App\Models\Banda;
use App\Http\Requests\StoreBandaRequest;
use App\Http\Requests\UpdateBandaRequest;

class BandaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $mensaje = "Hola desde el controlador de bandas";    
    return view("bandas.index", compact('mensaje'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBandaRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Banda $banda)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Banda $banda)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBandaRequest $request, Banda $banda)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Banda $banda)
    {
        //
    }
}
