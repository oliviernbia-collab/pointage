@php($department = $department ?? null)

<div class="groupe-champ">
    <label for="nom">Nom du département</label>
    <input type="text" id="nom" name="nom" value="{{ old('nom', $department?->nom) }}" required>
</div>

<div class="groupe-champ">
    <label for="responsable_id">Responsable (manager)</label>
    <select id="responsable_id" name="responsable_id">
        <option value="">-- Aucun --</option>
        @foreach($managers as $manager)
            <option value="{{ $manager->id }}" @selected(old('responsable_id', $department?->responsable_id) == $manager->id)>{{ $manager->name }}</option>
        @endforeach
    </select>
</div>
