@extends('layouts.app')

@section('titre', 'Nouvel employé')

@section('contenu')
    <div class="entete-page">
        <h2><i class="fa-solid fa-user-plus"></i> Nouvel employé</h2>
        <a href="{{ route('employes.index') }}" class="btn btn-contour"><i class="fa-solid fa-arrow-left"></i> Retour</a>
    </div>

    <div class="carte" style="max-width:700px;">
        <form action="{{ route('employes.store') }}" method="POST">
            @csrf
            @include('employes._formulaire')
            <button type="submit" class="btn btn-primaire"><i class="fa-solid fa-floppy-disk"></i> Enregistrer</button>
        </form>
    </div>
@endsection
