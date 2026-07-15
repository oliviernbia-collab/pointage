@extends('layouts.app')

@section('titre', 'Employés')

@section('contenu')
    <div class="entete-page">
        <h2><i class="fa-solid fa-users"></i> Gestion des employés</h2>
        <a href="{{ route('employes.create') }}" class="btn btn-primaire">
            <i class="fa-solid fa-user-plus"></i> Nouvel employé
        </a>
    </div>

    <div class="carte">
        <div class="tableau-wrapper">
            <table class="tableau">
                <thead>
                    <tr>
                        <th>Matricule</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Département</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employes as $employe)
                        <tr>
                            <td>{{ $employe->matricule }}</td>
                            <td>{{ $employe->name }}</td>
                            <td>{{ $employe->email }}</td>
                            <td><span class="badge badge-{{ $employe->role }}">{{ ucfirst($employe->role) }}</span></td>
                            <td>{{ $employe->department?->nom ?? '-' }}</td>
                            <td>
                                @if($employe->actif)
                                    <span class="badge badge-present">Actif</span>
                                @else
                                    <span class="badge badge-absent">Désactivé</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('employes.edit', $employe) }}" class="btn btn-contour" style="padding:6px 12px;"><i class="fa-solid fa-pen"></i></a>
                                <form action="{{ route('employes.toggle-actif', $employe) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn {{ $employe->actif ? 'btn-danger' : 'btn-succes' }}" style="padding:6px 12px;">
                                        <i class="fa-solid {{ $employe->actif ? 'fa-ban' : 'fa-check' }}"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="texte-attenue">Aucun employé enregistré.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $employes->links() }}
    </div>
@endsection
