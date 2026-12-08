@extends('layouts.app')

@section('titre', 'Créer un compte — FitTrack')

@section('contenu')
    <div class="page-auth">
        <div class="page-auth__presentation">
            <p class="surtitre">Rejoindre FitTrack</p>
            <h1>Ton premier programme commence aujourd’hui.</h1>
            <p>Un compte gratuit pour choisir un programme, réserver des séances et suivre tes mesures.</p>
        </div>

        <form class="carte formulaire" action="{{ route('inscription.store') }}" method="POST">
            @csrf

            <h2>Inscription</h2>

            <div class="champ">
                <label for="name">Nom complet</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required autofocus>
            </div>

            <div class="champ">
                <label for="email">Adresse e-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
            </div>

            <div class="champ">
                <label for="password">Mot de passe</label>
                <input id="password" name="password" type="password" autocomplete="new-password" required>
                <p class="aide">8 caractères minimum.</p>
            </div>

            <div class="champ">
                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
            </div>

            <button class="bouton bouton--plein bouton--bloc" type="submit">Créer mon compte</button>

            <p class="formulaire__pied">
                Déjà inscrit ?
                <a href="{{ route('connexion') }}">Se connecter</a>
            </p>
        </form>
    </div>
@endsection
