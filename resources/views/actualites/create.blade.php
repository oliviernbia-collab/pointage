@extends('layouts.app')

@section('titre', 'Nouvelle actualité')

@section('contenu')
    <div class="entete-page">
        <h2><i class="fa-solid fa-newspaper"></i> Nouvelle actualité</h2>
        <a href="{{ route('actualites.index') }}" class="btn btn-contour"><i class="fa-solid fa-arrow-left"></i> Retour</a>
    </div>

    <div class="carte" style="max-width:700px;">
        <form action="{{ route('actualites.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('actualites._formulaire')
            <button type="submit" class="btn btn-primaire"><i class="fa-solid fa-floppy-disk"></i> Publier</button>
        </form>
    </div>
@endsection
