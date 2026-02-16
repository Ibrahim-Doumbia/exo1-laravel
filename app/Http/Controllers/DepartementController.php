<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use Illuminate\Http\Request;

class DepartementController extends Controller
{
    // création d'un departement
    public function store(Request $request){
        $request->validate([
            'nom' => 'required|string|max:100',
            'description' => 'nullable|string'
        ]);

        $departement = Departement::create([
            'nom' => $request->nom,
            'description' => $request->description
        ]);

        return response()->json([
            'message' => 'Departement créé avec succès',
            'data' => $departement
        ], 201);
    }

    public function index(){
        return Departement::all();
    }

    public function show($id){
        $departement = Departement::findOrFail($id);

        return response()->json([
            'message' => 'Departement récupéré avec succès',
            'data' => $departement
        ]);
    }

    public function update(Request $request, $id){
        $departement = Departement::findOrFail($id);

        $request->validate([
            'nom' => 'required|string|max:100',
            'description' => 'nullable|string'
        ]);

        $departement->update($request->all());

        return response()->json([
            'message' => 'Departement modifié avec succès',
            'data' => $departement
        ]);
    }

    public function destroy($id){
        $departement = Departement::findOrFail($id);
        $departement->delete();

        return response()->json([
            'message' => 'Departement supprimé',
        ]);
    }
}
