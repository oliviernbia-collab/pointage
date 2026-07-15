@extends('layouts.app')

@section('titre', 'Rapports')

@section('contenu')
    <div class="entete-page">
        <h2><i class="fa-solid fa-file-lines"></i> Rapports de pointage</h2>
        <div class="actions-filtres">
            <a href="{{ route('rapports.pdf', request()->query()) }}" class="btn btn-danger"><i class="fa-solid fa-file-pdf"></i> Export PDF</a>
            <a href="{{ route('rapports.csv', request()->query()) }}" class="btn btn-succes"><i class="fa-solid fa-file-csv"></i> Export CSV</a>
        </div>
    </div>

    <div class="carte">
        <form method="GET" class="filtres-form">
            <div class="groupe-champ" style="margin-bottom:0;">
                <label for="debut">Du</label>
                <input type="date" id="debut" name="debut" value="{{ request('debut', now()->startOfMonth()->toDateString()) }}">
            </div>
            <div class="groupe-champ" style="margin-bottom:0;">
                <label for="fin">Au</label>
                <input type="date" id="fin" name="fin" value="{{ request('fin', now()->toDateString()) }}">
            </div>
            <div class="groupe-champ" style="margin-bottom:0;">
                <label for="department_id">Département</label>
                <select id="department_id" name="department_id">
                    <option value="">Tous</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>{{ $department->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div class="groupe-champ" style="margin-bottom:0;">
                <label for="statut">Statut</label>
                <select id="statut" name="statut">
                    <option value="">Tous</option>
                    <option value="present" @selected(request('statut') === 'present')>Présent</option>
                    <option value="retard" @selected(request('statut') === 'retard')>Retard</option>
                    <option value="absent" @selected(request('statut') === 'absent')>Absent</option>
                </select>
            </div>
            <div class="actions-filtres">
                <button type="submit" class="btn btn-primaire"><i class="fa-solid fa-filter"></i> Filtrer</button>
            </div>
        </form>

        <div class="tableau-wrapper">
            <table class="tableau">
                <thead>
                    <tr>
                        <th>Matricule</th>
                        <th>Employé</th>
                        <th>Département</th>
                        <th>Date</th>
                        <th>Arrivée</th>
                        <th>Départ</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pointages as $pointage)
                        <tr>
                            <td>{{ $pointage->user->matricule }}</td>
                            <td>{{ $pointage->user->name }}</td>
                            <td>{{ $pointage->user->department?->nom ?? '-' }}</td>
                            <td>{{ $pointage->date->format('d/m/Y') }}</td>
                            <td>{{ $pointage->heure_arrivee ? \Illuminate\Support\Carbon::parse($pointage->heure_arrivee)->format('H:i') : '-' }}</td>
                            <td>{{ $pointage->heure_depart ? \Illuminate\Support\Carbon::parse($pointage->heure_depart)->format('H:i') : '-' }}</td>
                            <td><span class="badge badge-{{ $pointage->statut }}">{{ ucfirst($pointage->statut) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="texte-attenue">Aucune donnée pour cette période.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $pointages->links() }}
    </div>
@endsection
