@extends('layouts.app')

@section('titre', 'Nouvelle demande d\'absence')

@section('contenu')
    <div class="entete-page">
        <h2><i class="fa-solid fa-plane-departure"></i> Nouvelle demande d'absence</h2>
        <a href="{{ route('absences.index') }}" class="btn btn-contour"><i class="fa-solid fa-arrow-left"></i> Retour</a>
    </div>

    <div class="carte" style="max-width:600px;">
        <form action="{{ route('absences.store') }}" method="POST">
            @csrf
            <div class="groupe-champ">
                <label for="type">Type d'absence</label>
                <select id="type" name="type" required>
                    <option value="conge" @selected(old('type') === 'conge')>Congé</option>
                    <option value="maladie" @selected(old('type') === 'maladie')>Maladie</option>
                    <option value="autre" @selected(old('type') === 'autre')>Autre</option>
                </select>
            </div>

            <div class="ligne-formulaire">
                <div class="groupe-champ">
                    <label for="date_debut">Date de début</label>
                    <input type="date" id="date_debut" name="date_debut" value="{{ old('date_debut') }}" required>
                </div>
                <div class="groupe-champ">
                    <label for="date_fin">Date de fin</label>
                    <input type="date" id="date_fin" name="date_fin" value="{{ old('date_fin') }}" required>
                </div>
            </div>

            <div class="groupe-champ">
                <label for="motif">Motif</label>
                <textarea id="motif" name="motif" rows="4" required>{{ old('motif') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primaire"><i class="fa-solid fa-paper-plane"></i> Envoyer la demande</button>
        </form>
    </div>
@endsection
