<?php

namespace App\Http\Controllers;

use App\Models\Emprunt;
use App\Models\Retour;
use Illuminate\Http\Request;

class RetourController extends Controller
{
    public function store(Request $request)
    {
        $donnees = $request->validate([
            'emprunt_id' => 'required|exists:emprunts,id',
        ]);

        $emprunt = Emprunt::find($donnees['emprunt_id']);

        if ($emprunt->retour) {
            return response()->json(['message' => 'Ce livre est déjà retourné.'], 422);
        }

        $emprunt->livre->increment('quantite');

        return Retour::create([
            'emprunt_id' => $emprunt->id,
            'date_retour' => now()->toDateString(),
        ]);
    }
}