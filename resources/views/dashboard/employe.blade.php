@extends('layouts.app')

@section('titre', 'Mon pointage')

@section('contenu')
    <div class="carte">
        <div class="zone-pointage">
            <div class="horloge" data-horloge>--:--:--</div>
            <div class="date-jour">{{ \Illuminate\Support\Carbon::today()->translatedFormat('l d F Y') }}</div>

            <div class="alerte" data-message-pointage style="display:none;"></div>

            <div class="boutons-pointage">
                <button type="button" class="bouton-pointer arrivee" data-action="pointer-arrivee"
                        @if($pointageDuJour && $pointageDuJour->heure_arrivee) disabled @endif>
                    <i class="fa-solid fa-right-to-bracket"></i>
                    Pointer l'arrivée
                </button>
                <button type="button" class="bouton-pointer depart" data-action="pointer-depart"
                        @if(!$pointageDuJour || !$pointageDuJour->heure_arrivee || $pointageDuJour->heure_depart) disabled @endif>
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Pointer le départ
                </button>
            </div>
        </div>
    </div>

    <div class="grille-stats">
        <div class="stat-carte">
            <div class="icone"><i class="fa-solid fa-door-open"></i></div>
            <div>
                <div class="valeur">{{ $pointageDuJour?->heure_arrivee ? \Illuminate\Support\Carbon::parse($pointageDuJour->heure_arrivee)->format('H:i') : '--:--' }}</div>
                <div class="libelle">Heure d'arrivée</div>
            </div>
        </div>
        <div class="stat-carte danger">
            <div class="icone"><i class="fa-solid fa-door-closed"></i></div>
            <div>
                <div class="valeur">{{ $pointageDuJour?->heure_depart ? \Illuminate\Support\Carbon::parse($pointageDuJour->heure_depart)->format('H:i') : '--:--' }}</div>
                <div class="libelle">Heure de départ</div>
            </div>
        </div>
        <div class="stat-carte {{ $pointageDuJour?->statut === 'retard' ? 'warning' : 'succes' }}">
            <div class="icone"><i class="fa-solid fa-circle-info"></i></div>
            <div>
                <div class="valeur" style="font-size:16px;">
                    @if($pointageDuJour)
                        <span class="badge badge-{{ $pointageDuJour->statut }}">{{ ucfirst($pointageDuJour->statut) }}</span>
                    @else
                        <span class="texte-attenue">Pas encore pointé</span>
                    @endif
                </div>
                <div class="libelle">Statut du jour</div>
            </div>
        </div>
    </div>

    <div class="carte">
        <h3 class="carte-titre"><i class="fa-solid fa-clock-rotate-left"></i> Mon historique récent</h3>
        <div class="tableau-wrapper">
            <table class="tableau">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Département</th>
                        <th>Arrivée</th>
                        <th>Départ</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($historique as $ligne)
                        <tr>
                            <td>{{ $ligne->date->format('d/m/Y') }}</td>
                            <td>{{ auth()->user()->department?->nom ?? '-' }}</td>
                            <td>{{ $ligne->heure_arrivee ? \Illuminate\Support\Carbon::parse($ligne->heure_arrivee)->format('H:i') : '-' }}</td>
                            <td>{{ $ligne->heure_depart ? \Illuminate\Support\Carbon::parse($ligne->heure_depart)->format('H:i') : '-' }}</td>
                            <td><span class="badge badge-{{ $ligne->statut }}">{{ ucfirst($ligne->statut) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="texte-attenue">Aucun pointage enregistré pour le moment.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
