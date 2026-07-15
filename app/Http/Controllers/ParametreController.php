<?php

namespace App\Http\Controllers;

use App\Models\Parametre;
use Illuminate\Http\Request;

class ParametreController extends Controller
{
    public function edit()
    {
        $parametre = Parametre::actuel();

        return view('parametres.edit', compact('parametre'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nom_entreprise' => ['required', 'string', 'max:255'],
            'heure_debut_travail' => ['required', 'date_format:H:i'],
            'heure_fin_travail' => ['required', 'date_format:H:i', 'after:heure_debut_travail'],
            'tolerance_retard_minutes' => ['required', 'integer', 'min:0', 'max:120'],
        ]);

        Parametre::actuel()->update($data);

        return back()->with('succes', 'Paramètres mis à jour avec succès.');
    }
}
