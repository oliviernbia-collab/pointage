<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Helvetica', Arial, sans-serif; color: #1e293b; font-size: 12px; }
        h1 { color: #0a2540; font-size: 18px; margin-bottom: 2px; }
        p.periode { color: #64748b; margin-top: 0; margin-bottom: 18px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #eef4ff; color: #0a2540; text-align: left; padding: 8px; border-bottom: 2px solid #1d4ed8; }
        td { padding: 7px 8px; border-bottom: 1px solid #e2e8f0; }
        .statut-present { color: #16a34a; font-weight: bold; }
        .statut-retard { color: #d97706; font-weight: bold; }
        .statut-absent { color: #dc2626; font-weight: bold; }
        .statut-conge { color: #1d4ed8; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Rapport de pointage - SHINYGOLD-CI</h1>
    <p class="periode">Période : {{ $periode }} &mdash; Généré le {{ now()->format('d/m/Y à H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>Matricule</th>
                <th>Employé</th>
                <th>Date</th>
                <th>Arrivée</th>
                <th>Départ</th>
                <th>Statut</th>
                <th>Retard (min)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pointages as $pointage)
                <tr>
                    <td>{{ $pointage->user->matricule }}</td>
                    <td>{{ $pointage->user->name }}</td>
                    <td>{{ $pointage->date->format('d/m/Y') }}</td>
                    <td>{{ $pointage->heure_arrivee ? \Illuminate\Support\Carbon::parse($pointage->heure_arrivee)->format('H:i') : '-' }}</td>
                    <td>{{ $pointage->heure_depart ? \Illuminate\Support\Carbon::parse($pointage->heure_depart)->format('H:i') : '-' }}</td>
                    <td class="statut-{{ $pointage->statut }}">{{ ucfirst($pointage->statut) }}</td>
                    <td>{{ $pointage->retard_minutes ?? 0 }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Aucune donnée pour cette période.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
