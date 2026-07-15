@extends('layouts.app')

@section('titre', 'Absences')

@section('contenu')
    <div class="entete-page">
        <h2><i class="fa-solid fa-plane-departure"></i> {{ auth()->user()->isEmploye() ? 'Mes absences' : 'Absences de l\'équipe' }}</h2>
        @if(auth()->user()->isEmploye())
            <a href="{{ route('absences.create') }}" class="btn btn-primaire"><i class="fa-solid fa-plus"></i> Nouvelle demande</a>
        @endif
    </div>

    <div class="carte">
        <div class="tableau-wrapper">
            <table class="tableau">
                <thead>
                    <tr>
                        @unless(auth()->user()->isEmploye())
                            <th>Employé</th>
                        @endunless
                        <th>Type</th>
                        <th>Période</th>
                        <th>Motif</th>
                        <th>Statut</th>
                        @unless(auth()->user()->isEmploye())
                            <th>Actions</th>
                        @endunless
                    </tr>
                </thead>
                <tbody>
                    @forelse($absences as $absence)
                        <tr>
                            @unless(auth()->user()->isEmploye())
                                <td>{{ $absence->user->name }}</td>
                            @endunless
                            <td>{{ ucfirst($absence->type) }}</td>
                            <td>{{ $absence->date_debut->format('d/m/Y') }} - {{ $absence->date_fin->format('d/m/Y') }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($absence->motif, 50) }}</td>
                            <td><span class="badge badge-{{ $absence->statut }}">{{ ucfirst(str_replace('_', ' ', $absence->statut)) }}</span></td>
                            @unless(auth()->user()->isEmploye())
                                <td>
                                    @if($absence->statut === 'en_attente')
                                        <form action="{{ route('absences.approuver', $absence) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-succes" style="padding:6px 12px;"><i class="fa-solid fa-check"></i></button>
                                        </form>
                                        <form action="{{ route('absences.rejeter', $absence) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-danger" style="padding:6px 12px;"><i class="fa-solid fa-xmark"></i></button>
                                        </form>
                                    @else
                                        <span class="texte-attenue">Traité</span>
                                    @endif
                                </td>
                            @endunless
                        </tr>
                    @empty
                        <tr><td colspan="6" class="texte-attenue">Aucune demande d'absence.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $absences->links() }}
    </div>
@endsection
