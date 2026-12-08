<footer class="pied-de-page">
    <div class="conteneur pied-de-page__interieur">
        <div>
            <strong class="marque__texte">FitTrack</strong>
            <p>Des programmes clairs, des coachs présents, des progrès mesurables.</p>
        </div>

        <nav aria-label="Liens de pied de page">
            <a href="{{ route('programmes.index') }}">Programmes</a>
            <a href="{{ route('coachs') }}">Coachs</a>
            <a href="{{ route('a-propos') }}">À propos</a>
            @guest
                <a href="{{ route('inscription') }}">Créer un compte</a>
            @endguest
        </nav>
    </div>

    <div class="conteneur pied-de-page__mention">
        <p>&copy; {{ now()->year }} FitTrack — Projet pédagogique. Tous droits réservés.</p>
    </div>
</footer>
