@extends('layouts.app')

@section('titre', 'Modifier un département')

@section('contenu')
    <div class="entete-page">
        <h2><i class="fa-solid fa-building"></i> Modifier {{ $department->nom }}</h2>
        <a href="{{ route('departments.index') }}" class="btn btn-contour"><i class="fa-solid fa-arrow-left"></i> Retour</a>
    </div>

    <div class="carte" style="max-width:600px;">
        <form action="{{ route('departments.update', $department) }}" method="POST">
            @csrf
            @method('PUT')
            @include('departments._formulaire')
            <button type="submit" class="btn btn-primaire"><i class="fa-solid fa-floppy-disk"></i> Mettre à jour</button>
        </form>
    </div>
@endsection
