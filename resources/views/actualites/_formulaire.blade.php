@php($actualite = $actualite ?? null)

<div class="groupe-champ">
    <label for="titre">Titre</label>
    <input type="text" id="titre" name="titre" value="{{ old('titre', $actualite?->titre) }}" required>
</div>

<div class="groupe-champ">
    <label for="date_publication">Date de publication</label>
    <input type="date" id="date_publication" name="date_publication" value="{{ old('date_publication', $actualite?->date_publication?->toDateString() ?? now()->toDateString()) }}" required>
</div>

<div class="groupe-champ">
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="5" required>{{ old('description', $actualite?->description) }}</textarea>
</div>

<div class="groupe-champ">
    <label for="image">Image {{ $actualite?->image ? '(laisser vide pour conserver l\'image actuelle)' : '(optionnel)' }}</label>
    <input type="file" id="image" name="image" accept="image/*">
    @if($actualite?->image)
        <img src="{{ asset('storage/'.$actualite->image) }}" alt="{{ $actualite->titre }}" style="max-width:200px; margin-top:10px; border-radius:8px;">
    @endif
</div>
