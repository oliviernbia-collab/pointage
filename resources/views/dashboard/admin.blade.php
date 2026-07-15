@extends('layouts.app')

@section('titre', 'Tableau de bord')

@section('contenu')
    <div class="grille-stats" data-stats-dashboard>
        <div class="stat-carte">
            <div class="icone"><i class="fa-solid fa-users"></i></div>
            <div>
                <div class="valeur" data-stat="total">{{ $stats['total'] }}</div>
                <div class="libelle">Employés suivis</div>
            </div>
        </div>
        <div class="stat-carte succes">
            <div class="icone"><i class="fa-solid fa-circle-check"></i></div>
            <div>
                <div class="valeur" data-stat="presents">{{ $stats['presents'] }}</div>
                <div class="libelle">Présents aujourd'hui</div>
            </div>
        </div>
        <div class="stat-carte warning">
            <div class="icone"><i class="fa-solid fa-clock"></i></div>
            <div>
                <div class="valeur" data-stat="retards">{{ $stats['retards'] }}</div>
                <div class="libelle">En retard</div>
            </div>
        </div>
        <div class="stat-carte danger">
            <div class="icone"><i class="fa-solid fa-circle-xmark"></i></div>
            <div>
                <div class="valeur" data-stat="absents">{{ $stats['absents'] }}</div>
                <div class="libelle">Absents</div>
            </div>
        </div>
    </div>

    <div class="carte">
        <h3 class="carte-titre"><i class="fa-solid fa-list-check"></i> Présences du jour</h3>
        <div class="tableau-wrapper">
            <table class="tableau">
                <thead>
                    <tr>
                        <th>Employé</th>
                        <th>Statut</th>
                        <th>Arrivée</th>
                        <th>Départ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stats['liste'] as $ligne)
                        <tr>
                            <td>{{ $ligne['nom'] }}</td>
                            <td><span class="badge badge-{{ $ligne['statut'] }}">{{ ucfirst($ligne['statut']) }}</span></td>
                            <td>{{ $ligne['heure_arrivee'] ? \Illuminate\Support\Carbon::parse($ligne['heure_arrivee'])->format('H:i') : '-' }}</td>
                            <td>{{ $ligne['heure_depart'] ? \Illuminate\Support\Carbon::parse($ligne['heure_depart'])->format('H:i') : '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="texte-attenue">Aucun pointage enregistré pour le moment aujourd'hui.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="carte">
        <h3 class="carte-titre"><i class="fa-solid fa-plane-departure"></i> Demandes d'absence en attente</h3>
        <div class="tableau-wrapper">
            <table class="tableau">
                <thead>
                    <tr>
                        <th>Employé</th>
                        <th>Type</th>
                        <th>Période</th>
                        <th>Motif</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($absencesEnAttente as $absence)
                        <tr>
                            <td>{{ $absence->user->name }}</td>
                            <td>{{ ucfirst($absence->type) }}</td>
                            <td>{{ $absence->date_debut->format('d/m/Y') }} - {{ $absence->date_fin->format('d/m/Y') }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($absence->motif, 40) }}</td>
                            <td>
                                <form action="{{ route('absences.approuver', $absence) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-succes" style="padding:6px 12px;"><i class="fa-solid fa-check"></i></button>
                                </form>
                                <form action="{{ route('absences.rejeter', $absence) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-danger" style="padding:6px 12px;"><i class="fa-solid fa-xmark"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="texte-attenue">Aucune demande en attente.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
