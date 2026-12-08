@php($utilisateur = auth()->user())
<header class="entete">
    <div class="conteneur entete__interieur">
        <a class="marque" href="{{ route('accueil') }}">
            <span class="marque__pastille" aria-hidden="true">F</span>
            <span>FitTrack</span>
        </a>

        <button class="menu-bouton" type="button" aria-expanded="false" aria-controls="navigation-principale" data-menu-bouton>
            Menu
        </button>

        <nav id="navigation-principale" class="navigation" aria-label="Navigation principale" data-menu>
            <a href="{{ route('accueil') }}" @if(request()->routeIs('accueil')) aria-current="page" @endif>Accueil</a>
            <a href="{{ route('programmes.index') }}" @if(request()->routeIs('programmes.*')) aria-current="page" @endif>Programmes</a>
            <a href="{{ route('coachs') }}" @if(request()->routeIs('coachs')) aria-current="page" @endif>Coachs</a>
            <a href="{{ route('a-propos') }}" @if(request()->routeIs('a-propos')) aria-current="page" @endif>À propos</a>

            @auth
                <span class="navigation__separateur" aria-hidden="true"></span>
                <a href="{{ route($utilisateur->routeTableauDeBord()) }}">Mon espace</a>

                @if($utilisateur->estClient())
                    <a href="{{ route('client.programme') }}">Mon programme</a>
                    <a href="{{ route('client.seances.index') }}">Mes séances</a>
                @elseif($utilisateur->estCoach())
                    <a href="{{ route('coach.programmes.index') }}">Mes programmes</a>
                    <a href="{{ route('coach.seances.index') }}">Mes séances</a>
                @elseif($utilisateur->estAdmin())
                    <a href="{{ route('admin.utilisateurs.index') }}">Utilisateurs</a>
                    <a href="{{ route('admin.abonnements.index') }}">Abonnements</a>
                @endif

                <a href="{{ route('profil.edit') }}">Profil</a>
                <form action="{{ route('deconnexion') }}" method="POST" class="navigation__formulaire">
                    @csrf
                    <button type="submit" class="bouton bouton--fantome bouton--petit">Déconnexion</button>
                </form>
            @else
                <span class="navigation__separateur" aria-hidden="true"></span>
                <a href="{{ route('connexion') }}">Connexion</a>
                <a href="{{ route('inscription') }}" class="bouton bouton--plein bouton--petit">S’inscrire</a>
            @endauth
        </nav>
    </div>
</header>
