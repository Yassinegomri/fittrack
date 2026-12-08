<article class="carte-programme">
    <a class="carte-programme__visuel" href="{{ route('programmes.show', $programme) }}">
        <img src="{{ $programme->urlPhoto() }}" alt="Programme {{ $programme->titre }}" loading="lazy">
        <span class="etiquette etiquette--niveau">{{ $programme->niveau }}</span>
    </a>

    <div class="carte-programme__contenu">
        <h3><a href="{{ route('programmes.show', $programme) }}">{{ $programme->titre }}</a></h3>
        <p class="carte-programme__coach">
            <x-avatar :utilisateur="$programme->coach" :taille="28" />
            <span>{{ $programme->coach->name }}</span>
        </p>
        <p class="carte-programme__description">{{ \Illuminate\Support\Str::limit($programme->description, 110) }}</p>

        <ul class="carte-programme__meta">
            <li>{{ $programme->semaines }} semaines</li>
            <li>{{ $programme->seances_par_semaine }} séance{{ $programme->seances_par_semaine > 1 ? 's' : '' }}/semaine</li>
            <li>{{ $programme->inscriptions_count }} inscrit{{ $programme->inscriptions_count > 1 ? 's' : '' }}</li>
        </ul>

        <a class="bouton bouton--contour bouton--bloc" href="{{ route('programmes.show', $programme) }}">
            Découvrir le programme
        </a>
    </div>
</article>
