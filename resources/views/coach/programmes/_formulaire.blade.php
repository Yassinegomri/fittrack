@php($programme = $programme ?? null)
@php($enModification = $programme !== null)

<form
    class="carte formulaire"
    action="{{ $enModification ? route('coach.programmes.update', $programme) : route('coach.programmes.store') }}"
    method="POST"
>
    @csrf
    @if($enModification)
        @method('PUT')
    @endif

    <div class="champ">
        <label for="titre">Titre du programme</label>
        <input id="titre" name="titre" type="text" value="{{ old('titre', $programme?->titre) }}" minlength="5" maxlength="120" required>
    </div>

    <div class="champ">
        <label for="niveau">Niveau</label>
        <select id="niveau" name="niveau" required>
            @foreach($niveaux as $niveau)
                <option value="{{ $niveau }}" @selected(old('niveau', $programme?->niveau) === $niveau)>{{ $niveau }}</option>
            @endforeach
        </select>
    </div>

    <div class="champ">
        <label for="semaines">Durée (semaines)</label>
        <input id="semaines" name="semaines" type="number" min="1" max="52" value="{{ old('semaines', $programme?->semaines ?? 8) }}" required>
    </div>

    <div class="champ">
        <label for="seances_par_semaine">Séances par semaine</label>
        <input id="seances_par_semaine" name="seances_par_semaine" type="number" min="1" max="7" value="{{ old('seances_par_semaine', $programme?->seances_par_semaine ?? 3) }}" required>
    </div>

    <div class="champ">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="6" minlength="20" maxlength="600" required>{{ old('description', $programme?->description) }}</textarea>
        <p class="aide">Entre 20 et 600 caractères : objectif, contenu des séances, matériel nécessaire.</p>
    </div>

    <div class="actions-ligne">
        <button class="bouton bouton--plein" type="submit">{{ $enModification ? 'Enregistrer les modifications' : 'Créer le programme' }}</button>
        <a class="bouton bouton--fantome" href="{{ route('coach.programmes.index') }}">Annuler</a>
    </div>
</form>
