@extends('layouts.app')

@section('titre', $programme->titre.' — FitTrack')
@section('meta_description', \Illuminate\Support\Str::limit($programme->description, 150))

@section('contenu')
    <nav class="fil-ariane" aria-label="Fil d’Ariane">
        <a href="{{ route('programmes.index') }}">Programmes</a>
        <span aria-hidden="true">›</span>
        <span>{{ $programme->titre }}</span>
    </nav>

    <article class="fiche-programme">
        <div class="fiche-programme__visuel">
            <img src="{{ $programme->urlPhoto() }}" alt="Programme {{ $programme->titre }}">
            <span class="etiquette etiquette--niveau">{{ $programme->niveau }}</span>
        </div>

        <div class="fiche-programme__contenu">
            <h1>{{ $programme->titre }}</h1>

            <p class="fiche-programme__coach">
                <x-avatar :utilisateur="$programme->coach" :taille="40" />
                <span>Proposé par <strong>{{ $programme->coach->name }}</strong></span>
            </p>

            <dl class="fiche-programme__chiffres">
                <div>
                    <dt>Durée</dt>
                    <dd>{{ $programme->semaines }} semaines</dd>
                </div>
                <div>
                    <dt>Rythme</dt>
                    <dd>{{ $programme->seances_par_semaine }} séance{{ $programme->seances_par_semaine > 1 ? 's' : '' }}/semaine</dd>
                </div>
                <div>
                    <dt>Inscrits</dt>
                    <dd>{{ $programme->inscriptions_count }}</dd>
                </div>
            </dl>

            <div class="prose">
                <h2>Le programme</h2>
                <p>{{ $programme->description }}</p>
            </div>

            <div class="fiche-programme__actions">
                @guest
                    <a class="bouton bouton--plein" href="{{ route('connexion') }}">Se connecter pour rejoindre</a>
                    <a class="bouton bouton--contour" href="{{ route('inscription') }}">Créer un compte</a>
                @elseif(auth()->user()->estClient())
                    @if($inscription)
                        <div class="encart encart--succes">
                            <p>Tu suis ce programme — semaine {{ $inscription->semaine_actuelle }} sur {{ $programme->semaines }}.</p>
                            <a class="bouton bouton--plein" href="{{ route('client.programme') }}">Voir mon programme</a>
                        </div>

                        <form action="{{ route('client.inscriptions.destroy', $inscription) }}" method="POST" onsubmit="return confirm('Quitter ce programme ?');">
                            @csrf
                            @method('DELETE')
                            <button class="bouton bouton--danger" type="submit">Quitter le programme</button>
                        </form>
                    @else
                        <form action="{{ route('client.inscriptions.store', $programme) }}" method="POST">
                            @csrf
                            <button class="bouton bouton--plein" type="submit">Rejoindre ce programme</button>
                        </form>
                    @endif
                @else
                    <p class="aide">Seuls les membres peuvent rejoindre un programme.</p>
                @endauth
            </div>
        </div>
    </article>

    <section class="section">
        <h2>Ton coach pour ce programme</h2>
        <div class="grille grille--deux">
            <x-coach-carte :coach="$programme->coach" />
        </div>
    </section>
@endsection
