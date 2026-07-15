@extends('layouts.app')

@section('titre', 'Départements')

@section('contenu')
    <div class="entete-page">
        <h2><i class="fa-solid fa-building"></i> Départements</h2>
        <a href="{{ route('departments.create') }}" class="btn btn-primaire"><i class="fa-solid fa-plus"></i> Nouveau département</a>
    </div>

    <div class="carte">
        <div class="tableau-wrapper">
            <table class="tableau">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Responsable</th>
                        <th>Effectif</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departments as $department)
                        <tr>
                            <td>{{ $department->nom }}</td>
                            <td>{{ $department->responsable?->name ?? '-' }}</td>
                            <td>{{ $department->employes_count }}</td>
                            <td>
                                <a href="{{ route('departments.edit', $department) }}" class="btn btn-contour" style="padding:6px 12px;"><i class="fa-solid fa-pen"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="texte-attenue">Aucun département enregistré.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
