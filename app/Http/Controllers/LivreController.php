<?php

namespace App\Http\Controllers;

use App\Models\Emprunt;
use App\Models\Livre;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    public function index()
    {
        return Livre::all();
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'titre' => 'required|string',
            'auteur' => 'required|string',
            'quantite' => 'required|integer|min:1',
        ]);

        return Livre::create($donnees);
    }

    public function update(Request $request, Livre $livre)
    {
        $donnees = $request->validate([
            'titre' => 'required|string',
            'auteur' => 'required|string',
            'quantite' => 'required|integer|min:0',
        ]);

        $livre->update($donnees);

        return $livre;
    }

    public function destroy(Livre $livre)
    {
        if (Emprunt::where('livre_id', $livre->id)->exists()) {
            return response()->json(
                ['message' => 'Impossible de supprimer ce livre : il a déjà des emprunts.'],
                422
            );
        }

        $livre->delete();

        return response()->json(['message' => 'Livre supprimé.']);
    }
}