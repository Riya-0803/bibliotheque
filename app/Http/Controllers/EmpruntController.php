<?php

namespace App\Http\Controllers;

use App\Models\Emprunt;
use App\Models\Livre;
use Illuminate\Http\Request;

class EmpruntController extends Controller
{
    public function index()
    {
        return Emprunt::with(['livre', 'adherent', 'retour'])->get();
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'livre_id' => 'required|exists:livres,id',
            'adherent_id' => 'required|exists:adherents,id',
            'date_emprunt' => 'required|date',
            'date_retour_prevue' => 'required|date|after_or_equal:date_emprunt',
        ]);

        $livre = Livre::find($donnees['livre_id']);

        if ($livre->quantite < 1) {
            return response()->json(['message' => 'Ce livre n\'est plus disponible.'], 422);
        }

        $livre->decrement('quantite');

        return Emprunt::create($donnees);
    }
}