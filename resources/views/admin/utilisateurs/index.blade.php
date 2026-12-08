@extends('layouts.app')

@section('titre', 'Utilisateurs — Administration FitTrack')

@section('contenu')
    <header class="entete-page entete-page--ligne">
        <div>
            <p class="surtitre">Administration</p>
            <h1>Utilisateurs</h1>
            <p>{{ $utilisateurs->total() }} compte{{ $utilisateurs->total() > 1 ? 's' : '' }} au total.</p>
        </div>
        <a class="bouton bouton--contour" href="{{ route('admin.tableau-de-bord') }}">Retour au tableau de bord</a>
    </header>

    <form class="filtres" action="{{ route('admin.utilisateurs.index') }}" method="GET" role="search">
        <div class="champ champ--en-ligne">
            <label for="q" class="sr-only">Rechercher un utilisateur</label>
            <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Nom ou e-mail…">
        </div>

        <div class="champ champ--en-ligne">
            <label for="role" class="sr-only">Filtrer par rôle</label>
            <select id="role" name="role">
                <option value="">Tous les rôles</option>
                <option value="client" @selected(request('role') === 'client')>Client</option>
                <option value="coach" @selected(request('role') === 'coach')>Coach</option>
                <option value="admin" @selected(request('role') === 'admin')>Admin</option>
            </select>
        </div>

        <button class="bouton bouton--plein" type="submit">Filtrer</button>
    </form>

    <div class="carte">
        <table class="tableau">
            <caption class="sr-only">Comptes utilisateurs</caption>
            <thead>
                <tr>
                    <th scope="col">Utilisateur</th>
                    <th scope="col">E-mail</th>
                    <th scope="col">Rôle</th>
                    <th scope="col">Spécialité</th>
                    <th scope="col">Créé le</th>
                </tr>
            </thead>
            <tbody>
                @foreach($utilisateurs as $utilisateur)
                    <tr>
                        <td>
                            <span class="cellule-utilisateur">
                                <x-avatar :utilisateur="$utilisateur" :taille="32" />
                                <span>{{ $utilisateur->name }}</span>
                            </span>
                        </td>
                        <td>{{ $utilisateur->email }}</td>
                        <td>
                            <span class="etiquette @if($utilisateur->estAdmin()) etiquette--danger @elseif($utilisateur->estCoach()) etiquette--succes @endif">
                                {{ ucfirst($utilisateur->role) }}
                            </span>
                        </td>
                        <td>{{ $utilisateur->profilCoach?->specialite ?? '—' }}</td>
                        <td>{{ $utilisateur->created_at->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $utilisateurs->links('partials.pagination') }}

    <section class="section">
        <h2>Créer un compte</h2>

        <form class="carte formulaire" action="{{ route('admin.utilisateurs.store') }}" method="POST">
            @csrf

            <div class="champ">
                <label for="name">Nom complet</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required>
            </div>

            <div class="champ">
                <label for="email">Adresse e-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required>
            </div>

            <div class="deux-colonnes deux-colonnes--serre">
                <div class="champ">
                    <label for="password">Mot de passe</label>
                    <input id="password" name="password" type="password" required>
                    <p class="aide">8 caractères minimum.</p>
                </div>

                <div class="champ">
                    <label for="password_confirmation">Confirmation</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required>
                </div>
            </div>

            <div class="deux-colonnes deux-colonnes--serre">
                <div class="champ">
                    <label for="role">Rôle</label>
                    <select id="role" name="role">
                        <option value="client" @selected(old('role') === 'client')>Client</option>
                        <option value="coach" @selected(old('role') === 'coach')>Coach</option>
                        <option value="admin" @selected(old('role') === 'admin')>Administrateur</option>
                    </select>
                </div>

                <div class="champ">
                    <label for="specialite">Spécialité <span class="facultatif">(coach uniquement)</span></label>
                    <input id="specialite" name="specialite" type="text" value="{{ old('specialite') }}" maxlength="100">
                </div>
            </div>

            <button class="bouton bouton--plein" type="submit">Créer le compte</button>
        </form>
    </section>
@endsection
