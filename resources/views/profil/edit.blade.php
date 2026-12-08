@extends('layouts.app')

@section('titre', 'Mon profil — FitTrack')

@section('contenu')
    <header class="entete-page entete-page--compact">
        <p class="surtitre">Mon compte</p>
        <h1>Mon profil</h1>
        <p>Ces informations apparaissent dans ton espace et auprès de ton coach.</p>
    </header>

    <div class="deux-colonnes">
        <form class="carte formulaire" action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <h2>Informations personnelles</h2>

            <div class="champ">
                <label for="name">Nom complet</label>
                <input id="name" name="name" type="text" value="{{ old('name', $utilisateur->name) }}" required>
            </div>

            <div class="champ">
                <label for="email">Adresse e-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email', $utilisateur->email) }}" required>
            </div>

            <div class="champ">
                <label for="telephone">Téléphone <span class="facultatif">(facultatif)</span></label>
                <input id="telephone" name="telephone" type="tel" value="{{ old('telephone', $utilisateur->telephone) }}">
            </div>

            <div class="champ">
                <label for="objectif">Objectif personnel <span class="facultatif">(facultatif)</span></label>
                <textarea id="objectif" name="objectif" rows="3" maxlength="500">{{ old('objectif', $utilisateur->objectif) }}</textarea>
            </div>

            <div class="champ">
                <label for="avatar">Photo de profil <span class="facultatif">(JPG ou PNG, 2 Mo max)</span></label>
                <input id="avatar" name="avatar" type="file" accept="image/*">
            </div>

            @if($utilisateur->estCoach())
                <h2>Profil coach</h2>

                <div class="champ">
                    <label for="specialite">Spécialité</label>
                    <input id="specialite" name="specialite" type="text" value="{{ old('specialite', $utilisateur->profilCoach?->specialite) }}" required>
                </div>

                <div class="champ">
                    <label for="biographie">Présentation</label>
                    <textarea id="biographie" name="biographie" rows="4" maxlength="1000">{{ old('biographie', $utilisateur->profilCoach?->biographie) }}</textarea>
                </div>
            @endif

            <h2>Mot de passe</h2>

            <div class="champ">
                <label for="password">Nouveau mot de passe <span class="facultatif">(laisser vide pour conserver l’actuel)</span></label>
                <input id="password" name="password" type="password" autocomplete="new-password">
            </div>

            <div class="champ">
                <label for="password_confirmation">Confirmer le nouveau mot de passe</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
            </div>

            <button class="bouton bouton--plein" type="submit">Enregistrer</button>
        </form>

        <aside class="carte profil-resume">
            <x-avatar :utilisateur="$utilisateur" :taille="96" />
            <h2>{{ $utilisateur->name }}</h2>
            <p class="etiquette">{{ ucfirst($utilisateur->role) }}</p>
            <p>{{ $utilisateur->email }}</p>

            @if($utilisateur->objectif)
                <p class="profil-resume__objectif">{{ $utilisateur->objectif }}</p>
            @endif

            <a class="bouton bouton--contour bouton--bloc" href="{{ route($utilisateur->routeTableauDeBord()) }}">
                Retour à mon espace
            </a>
        </aside>
    </div>
@endsection
