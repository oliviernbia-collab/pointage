@php($employe = $employe ?? null)

<div class="ligne-formulaire">
    <div class="groupe-champ">
        <label for="matricule">Matricule</label>
        <input type="text" id="matricule" name="matricule" value="{{ old('matricule', $employe?->matricule) }}" required>
    </div>
    <div class="groupe-champ">
        <label for="name">Nom complet</label>
        <input type="text" id="name" name="name" value="{{ old('name', $employe?->name) }}" required>
    </div>
</div>

<div class="ligne-formulaire">
    <div class="groupe-champ">
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" value="{{ old('email', $employe?->email) }}" required>
    </div>
    <div class="groupe-champ">
        <label for="telephone">Téléphone</label>
        <input type="text" id="telephone" name="telephone" value="{{ old('telephone', $employe?->telephone) }}">
    </div>
</div>

<div class="ligne-formulaire">
    <div class="groupe-champ">
        <label for="role">Rôle</label>
        <select id="role" name="role" required>
            @foreach(['employe' => 'Employé', 'manager' => 'Manager', 'admin' => 'Administrateur'] as $valeur => $libelle)
                <option value="{{ $valeur }}" @selected(old('role', $employe?->role) === $valeur)>{{ $libelle }}</option>
            @endforeach
        </select>
    </div>
    <div class="groupe-champ">
        <label for="department_id">Département</label>
        <select id="department_id" name="department_id">
            <option value="">-- Aucun --</option>
            @foreach($departments as $department)
                <option value="{{ $department->id }}" @selected(old('department_id', $employe?->department_id) == $department->id)>{{ $department->nom }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="groupe-champ champ-mot-de-passe">
    <label for="password">Mot de passe {{ $employe ? '(laisser vide pour ne pas modifier)' : '' }}</label>
    <input type="password" id="password" name="password" placeholder="{{ $employe ? '••••••••' : 'password (par défaut)' }}">
    <button type="button" class="btn-oeil" data-cible="password" tabindex="-1">
        <i class="fa-solid fa-eye"></i>
    </button>
</div>
