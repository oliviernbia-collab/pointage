<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Pointage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isEmploye()) {
            $pointageDuJour = Pointage::where('user_id', $user->id)
                ->whereDate('date', Carbon::today())
                ->first();

            $historique = Pointage::where('user_id', $user->id)
                ->orderByDesc('date')
                ->limit(10)
                ->get();

            return view('dashboard.employe', compact('pointageDuJour', 'historique'));
        }

        $stats = $this->statsDuJour($user);

        $absencesEnAttente = Absence::whereIn('user_id', User::equipeVisiblePour($user)->pluck('id'))
            ->where('statut', 'en_attente')
            ->with('user')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.admin', compact('stats', 'absencesEnAttente'));
    }

    public function stats(Request $request)
    {
        return response()->json($this->statsDuJour($request->user()));
    }

    private function statsDuJour(User $user): array
    {
        $employesIds = User::equipeVisiblePour($user)->pluck('id');

        $pointagesDuJour = Pointage::whereIn('user_id', $employesIds)
            ->whereDate('date', Carbon::today())
            ->with('user')
            ->get();

        $total = $employesIds->count();
        $presents = $pointagesDuJour->where('statut', 'present')->count();
        $retards = $pointagesDuJour->where('statut', 'retard')->count();
        $absents = $total - $pointagesDuJour->count();

        return [
            'total' => $total,
            'presents' => $presents,
            'retards' => $retards,
            'absents' => $absents,
            'liste' => $pointagesDuJour->map(fn ($p) => [
                'nom' => $p->user->name,
                'statut' => $p->statut,
                'heure_arrivee' => $p->heure_arrivee,
                'heure_depart' => $p->heure_depart,
            ])->values(),
        ];
    }
}
