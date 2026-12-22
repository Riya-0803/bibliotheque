<?php

namespace App\Http\Controllers;

use App\Models\Adherent;
use App\Models\Emprunt;
use Illuminate\Http\Request;

class AdherentController extends Controller
{
    public function index()
    {
        return Adherent::all();
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'telephone' => 'required|string',
        ]);

        return Adherent::create($donnees);
    }

    public function update(Request $request, Adherent $adherent)
    {
        $donnees = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'telephone' => 'required|string',
        ]);

        $adherent->update($donnees);

        return $adherent;
    }

    public function destroy(Adherent $adherent)
    {
        if (Emprunt::where('adherent_id', $adherent->id)->exists()) {
            return response()->json(
                ['message' => 'Impossible de supprimer cet adhérent : il a déjà des emprunts.'],
                422
            );
        }

        $adherent->delete();

        return response()->json(['message' => 'Adhérent supprimé.']);
    }
}