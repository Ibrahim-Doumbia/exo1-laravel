<?php

namespace App\Http\Controllers;

use App\Models\Salle;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Afficher toutes les salles
       $salle = Salle::all();
       return view('index', compact('salle'));
    }

    //creation de la vue qui permettra de creer une salle
    public function create()
    {
        return view('createSalle');
    }

    // enregistrer une nouvelle salle
    public function store(Request $request)
    {
        $validate = $request->validate([
            'intitule' => 'required|string|max:100',
            'capacite' => 'required|integer',
            'equipements' => 'required|string',
            'description' => 'nullable|string'
        ]);

        $salle = Salle::create($validate);
        return redirect()->route('salles.index')->with('success', 'salle créee avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $salle = Salle::findOrFail($id);
        return view('show', compact('salle'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Salle $salle)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Salle $salle)
    {
        //
    }
}
