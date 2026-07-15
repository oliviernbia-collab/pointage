@extends('layouts.app')

@section('titre', 'Paramètres')

@section('contenu')
    <div class="entete-page">
        <h2><i class="fa-solid fa-gear"></i> Paramètres de l'application</h2>
    </div>

    <div class="carte" style="max-width:600px;">
        <form action="{{ route('parametres.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="groupe-champ">
                <label for="nom_entreprise">Nom de l'entreprise</label>
                <input type="text" id="nom_entreprise" name="nom_entreprise" value="{{ old('nom_entreprise', $parametre->nom_entreprise) }}" required>
            </div>

            <div class="ligne-formulaire">
                <div class="groupe-champ">
                    <label for="heure_debut_travail">Heure de début de travail</label>
                    <input type="time" id="heure_debut_travail" name="heure_debut_travail" value="{{ old('heure_debut_travail', \Illuminate\Support\Carbon::parse($parametre->heure_debut_travail)->format('H:i')) }}" required>
                </div>
                <div class="groupe-champ">
                    <label for="heure_fin_travail">Heure de fin de travail</label>
                    <input type="time" id="heure_fin_travail" name="heure_fin_travail" value="{{ old('heure_fin_travail', \Illuminate\Support\Carbon::parse($parametre->heure_fin_travail)->format('H:i')) }}" required>
                </div>
            </div>

            <div class="groupe-champ">
                <label for="tolerance_retard_minutes">Tolérance de retard (minutes)</label>
                <input type="number" id="tolerance_retard_minutes" name="tolerance_retard_minutes" min="0" max="120" value="{{ old('tolerance_retard_minutes', $parametre->tolerance_retard_minutes) }}" required>
            </div>

            <button type="submit" class="btn btn-primaire"><i class="fa-solid fa-floppy-disk"></i> Enregistrer</button>
        </form>
    </div>
@endsection
