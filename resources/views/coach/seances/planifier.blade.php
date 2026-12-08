@extends('layouts.app')

@section('titre', 'Planifier une séance — Espace coach FitTrack')

@section('contenu')
    <header class="entete-page entete-page--compact">
        <p class="surtitre">Espace coach</p>
        <h1>Planifier une séance</h1>
        <p>Seuls les clients inscrits à l’un de tes programmes apparaissent dans la liste.</p>
    </header>

    @if($clients->isEmpty())
        <div class="etat-vide">
            <h2>Aucun client disponible</h2>
            <p>Attends qu’un client rejoigne l’un de tes programmes pour planifier une séance.</p>
            <a class="bouton bouton--contour" href="{{ route('coach.seances.index') }}">Retour aux séances</a>
        </div>
    @else
        <form class="carte formulaire" action="{{ route('coach.seances.store') }}" method="POST">
            @csrf

            <div class="champ">
                <label for="client_id">Client</label>
                <select id="client_id" name="client_id" required>
                    <option value="">— Choisir un client —</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" @selected((int) old('client_id') === $client->id)>{{ $client->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="champ">
                <label for="titre">Intitulé de la séance</label>
                <input id="titre" name="titre" type="text" maxlength="120" value="{{ old('titre') }}" placeholder="Ex. : Haut du corps — force" required>
            </div>

            <div class="champ">
                <label for="planifiee_le">Date et heure</label>
                <input id="planifiee_le" name="planifiee_le" type="datetime-local" value="{{ old('planifiee_le') }}" required>
                <p class="aide">La séance doit être planifiée dans le futur.</p>
            </div>

            <div class="champ">
                <label for="duree_minutes">Durée (minutes)</label>
                <input id="duree_minutes" name="duree_minutes" type="number" min="15" max="240" value="{{ old('duree_minutes', 60) }}" required>
            </div>

            <div class="actions-ligne">
                <button class="bouton bouton--plein" type="submit">Planifier</button>
                <a class="bouton bouton--fantome" href="{{ route('coach.seances.index') }}">Annuler</a>
            </div>
        </form>
    @endif
@endsection
