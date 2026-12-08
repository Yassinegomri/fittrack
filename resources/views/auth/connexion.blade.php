@extends('layouts.app')

@section('titre', 'Connexion — FitTrack')

@section('contenu')
    <div class="page-auth">
        <div class="page-auth__presentation">
            <p class="surtitre">Espace membre</p>
            <h1>Reprends ta progression là où tu l’as laissée.</h1>
            <p>Séances, mesures, programmes : tout t’attend dans ton tableau de bord.</p>
        </div>

        <form class="carte formulaire" action="{{ route('connexion.store') }}" method="POST">
            @csrf

            <h2>Connexion</h2>

            <div class="champ">
                <label for="email">Adresse e-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
            </div>

            <div class="champ">
                <label for="password">Mot de passe</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
            </div>

            <label class="case">
                <input type="checkbox" name="se_souvenir" value="1" @checked(old('se_souvenir'))>
                <span>Se souvenir de moi</span>
            </label>

            <button class="bouton bouton--plein bouton--bloc" type="submit">Se connecter</button>

            <p class="formulaire__pied">
                Pas encore de compte ?
                <a href="{{ route('inscription') }}">Créer un compte</a>
            </p>
        </form>
    </div>
@endsection
