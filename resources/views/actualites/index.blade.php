@extends('layouts.app')

@section('titre', 'Actualités')

@section('contenu')
    <div class="entete-page">
        <h2><i class="fa-solid fa-newspaper"></i> Actualités de l'entreprise</h2>
        <a href="{{ route('actualites.create') }}" class="btn btn-primaire"><i class="fa-solid fa-plus"></i> Nouvelle actualité</a>
    </div>

    <div class="carte">
        <div class="tableau-wrapper">
            <table class="tableau">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Date de publication</th>
                        <th>Auteur</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($actualites as $actualite)
                        <tr>
                            <td>{{ $actualite->titre }}</td>
                            <td>{{ $actualite->date_publication->format('d/m/Y') }}</td>
                            <td>{{ $actualite->auteur?->name ?? '-' }}</td>
                            <td>
                                <a href="{{ route('actualites.edit', $actualite) }}" class="btn btn-contour" style="padding:6px 12px;"><i class="fa-solid fa-pen"></i></a>
                                <form action="{{ route('actualites.destroy', $actualite) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer cette actualité ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding:6px 12px;"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="texte-attenue">Aucune actualité publiée.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $actualites->links() }}
    </div>
@endsection
