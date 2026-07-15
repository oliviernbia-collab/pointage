@extends('layouts.app')

@section('titre', 'Modifier un employé')

@section('contenu')
    <div class="entete-page">
        <h2><i class="fa-solid fa-user-pen"></i> Modifier {{ $employe->name }}</h2>
        <a href="{{ route('employes.index') }}" class="btn btn-contour"><i class="fa-solid fa-arrow-left"></i> Retour</a>
    </div>

    <div class="carte" style="max-width:700px;">
        <form action="{{ route('employes.update', $employe) }}" method="POST">
            @csrf
            @method('PUT')
            @include('employes._formulaire')
            <button type="submit" class="btn btn-primaire"><i class="fa-solid fa-floppy-disk"></i> Mettre à jour</button>
        </form>
    </div>
@endsection
