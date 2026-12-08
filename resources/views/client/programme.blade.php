@extends('layouts.app')

@section('titre', 'Mon programme — FitTrack')

@section('contenu')
    <header class="entete-page entete-page--compact">
        <p class="surtitre">Espace client</p>
        <h1>Mon programme</h1>
    </header>

    @if(! $inscription)
        <div class="etat-vide">
            <h2>Aucun programme en cours</h2>
            <p>Choisis un programme dans le catalogue pour démarrer.</p>
            <a class="bouton bouton--plein" href="{{ route('programmes.index') }}">Parcourir les programmes</a>
        </div>
    @else
        <article class="carte programme-detail">
            <img class="programme-detail__photo" src="{{ $inscription->programme->urlPhoto() }}" alt="Programme {{ $inscription->programme->titre }}">

            <div class="programme-detail__contenu">
                <p class="etiquette etiquette--niveau">{{ $inscription->programme->niveau }}</p>
                <h2>{{ $inscription->programme->titre }}</h2>
                <p>{{ $inscription->programme->description }}</p>

                <dl class="fiche-programme__chiffres">
                    <div>
                        <dt>Durée</dt>
                        <dd>{{ $inscription->programme->semaines }} semaines</dd>
                    </div>
                    <div>
                        <dt>Rythme</dt>
                        <dd>{{ $inscription->programme->seances_par_semaine }} séances/semaine</dd>
                    </div>
                    <div>
                        <dt>Démarré le</dt>
                        <dd>{{ $inscription->commence_le->format('d/m/Y') }}</dd>
                    </div>
                </dl>

                <div class="barre-progression" role="progressbar" aria-valuenow="{{ $inscription->pourcentage() }}" aria-valuemin="0" aria-valuemax="100">
                    <span style="width: {{ $inscription->pourcentage() }}%"></span>
                </div>
                <p class="barre-progression__legende">
                    Semaine {{ $inscription->semaine_actuelle }} sur {{ $inscription->programme->semaines }} — {{ $inscription->pourcentage() }} %
                </p>

                <div class="programme-detail__coach">
                    <x-avatar :utilisateur="$inscription->programme->coach" :taille="48" />
                    <div>
                        <strong>{{ $inscription->programme->coach->name }}</strong>
                        <p class="aide">{{ $inscription->programme->coach->profilCoach?->specialite ?? 'Coach' }}</p>
                    </div>
                </div>

                <div class="actions-ligne">
                    <a class="bouton bouton--contour" href="{{ route('programmes.show', $inscription->programme) }}">Voir la fiche</a>
                    <a class="bouton bouton--contour" href="{{ route('client.seances.index') }}">Mes séances</a>
                    <form action="{{ route('client.inscriptions.destroy', $inscription) }}" method="POST" onsubmit="return confirm('Quitter ce programme ?');">
                        @csrf
                        @method('DELETE')
                        <button class="bouton bouton--danger" type="submit">Quitter le programme</button>
                    </form>
                </div>
            </div>
        </article>
    @endif
@endsection
