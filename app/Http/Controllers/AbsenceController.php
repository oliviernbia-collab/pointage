<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\User;
use Illuminate\Http\Request;

class AbsenceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Absence::with('user')->latest();

        if ($user->isEmploye()) {
            $query->where('user_id', $user->id);
        } else {
            $query->whereIn('user_id', User::equipeVisiblePour($user)->pluck('id'));
        }

        $absences = $query->paginate(15);

        return view('absences.index', compact('absences'));
    }

    public function create()
    {
        return view('absences.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:conge,maladie,autre'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after_or_equal:date_debut'],
            'motif' => ['required', 'string', 'max:1000'],
        ]);

        $data['user_id'] = $request->user()->id;

        Absence::create($data);

        return redirect()->route('absences.index')->with('succes', 'Demande envoyée avec succès.');
    }

    public function approuver(Request $request, Absence $absence)
    {
        $absence->update([
            'statut' => 'approuve',
            'traite_par_id' => $request->user()->id,
        ]);

        return back()->with('succes', 'Demande approuvée.');
    }

    public function rejeter(Request $request, Absence $absence)
    {
        $absence->update([
            'statut' => 'rejete',
            'traite_par_id' => $request->user()->id,
        ]);

        return back()->with('succes', 'Demande rejetée.');
    }
}
