@extends('layouts.app')

@section('titre', 'Nouveau département')

@section('contenu')
    <div class="entete-page">
        <h2><i class="fa-solid fa-building"></i> Nouveau département</h2>
        <a href="{{ route('departments.index') }}" class="btn btn-contour"><i class="fa-solid fa-arrow-left"></i> Retour</a>
    </div>

    <div class="carte" style="max-width:600px;">
        <form action="{{ route('departments.store') }}" method="POST">
            @csrf
            @include('departments._formulaire')
            <button type="submit" class="btn btn-primaire"><i class="fa-solid fa-floppy-disk"></i> Enregistrer</button>
        </form>
    </div>
@endsection
