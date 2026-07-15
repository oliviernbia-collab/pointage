<?php

namespace App\Http\Controllers;

use App\Models\Pointage;
use Illuminate\Http\Request;

class PointageController extends Controller
{
    public function arrivee(Request $request)
    {
        $pointage = Pointage::pointerArrivee($request->user());

        return response()->json([
            'message' => 'Arrivée enregistrée avec succès.',
            'pointage' => $pointage,
        ]);
    }

    public function depart(Request $request)
    {
        $pointage = Pointage::pointerDepart($request->user());

        if (! $pointage || ! $pointage->heure_arrivee) {
            return response()->json([
                'message' => "Vous devez d'abord pointer votre arrivée.",
            ], 422);
        }

        return response()->json([
            'message' => 'Départ enregistré avec succès.',
            'pointage' => $pointage,
        ]);
    }
}
