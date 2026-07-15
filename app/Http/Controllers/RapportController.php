<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Pointage;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class RapportController extends Controller
{
    public function index(Request $request)
    {
        $pointages = $this->pointagesFiltres($request)->paginate(20)->withQueryString();
        $departments = Department::orderBy('nom')->get();

        return view('rapports.index', compact('pointages', 'departments'));
    }

    public function exportPdf(Request $request)
    {
        $pointages = $this->pointagesFiltres($request)->get();
        $periode = $this->libellePeriode($request);

        $pdf = Pdf::loadView('rapports.pdf', compact('pointages', 'periode'));

        return $pdf->download('rapport-pointage-'.now()->format('Y-m-d').'.pdf');
    }

    public function exportCsv(Request $request)
    {
        $pointages = $this->pointagesFiltres($request)->get();

        $nomFichier = 'rapport-pointage-'.now()->format('Y-m-d').'.csv';

        $callback = function () use ($pointages) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Matricule', 'Nom', 'Date', 'Heure arrivée', 'Heure départ', 'Statut', 'Retard (min)']);

            foreach ($pointages as $pointage) {
                fputcsv($handle, [
                    $pointage->user->matricule,
                    $pointage->user->name,
                    $pointage->date->format('d/m/Y'),
                    $pointage->heure_arrivee,
                    $pointage->heure_depart,
                    $pointage->statut,
                    $pointage->retard_minutes,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$nomFichier.'"',
        ]);
    }

    private function pointagesFiltres(Request $request)
    {
        $user = $request->user();

        $query = Pointage::with('user.department')
            ->whereIn('user_id', User::equipeVisiblePour($user)->pluck('id'))
            ->orderByDesc('date');

        $debut = $request->date('debut') ?? Carbon::today()->startOfMonth();
        $fin = $request->date('fin') ?? Carbon::today();

        $query->whereBetween('date', [$debut->toDateString(), $fin->toDateString()]);

        if ($request->filled('department_id')) {
            $query->whereHas('user', fn ($q) => $q->where('department_id', $request->department_id));
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        return $query;
    }

    private function libellePeriode(Request $request): string
    {
        $debut = $request->date('debut') ?? Carbon::today()->startOfMonth();
        $fin = $request->date('fin') ?? Carbon::today();

        return $debut->format('d/m/Y').' au '.$fin->format('d/m/Y');
    }
}
