@extends('layouts.app')

@section('titre', 'FitTrack — Ton coach, ton programme, tes résultats')
@section('meta_description', 'Programmes de musculation, cardio et mobilité encadrés par des coachs certifiés. Suis tes progrès semaine après semaine avec FitTrack.')

@section('contenu')
    <section class="hero">
        <div class="hero__texte">
            <p class="surtitre">Coaching en ligne</p>
            <h1>Un programme clair. Un coach présent. Des progrès mesurables.</h1>
            <p class="hero__accroche">
                FitTrack rassemble tes séances, tes mesures et tes coachs dans un seul espace.
                Choisis un programme, tiens le rythme et regarde tes performances évoluer.
            </p>

            <div class="hero__actions">
                <a class="bouton bouton--plein" href="{{ route('programmes.index') }}">Explorer les programmes</a>
                @guest
                    <a class="bouton bouton--contour" href="{{ route('inscription') }}">Créer mon compte</a>
                @else
                    <a class="bouton bouton--contour" href="{{ route(auth()->user()->routeTableauDeBord()) }}">Ouvrir mon espace</a>
                @endguest
            </div>

            <dl class="hero__chiffres">
                <div>
                    <dt>Programmes</dt>
                    <dd>{{ $statistiques['programmes'] }}</dd>
                </div>
                <div>
                    <dt>Coachs</dt>
                    <dd>{{ $statistiques['coachs'] }}</dd>
                </div>
                <div>
                    <dt>Membres</dt>
                    <dd>{{ $statistiques['clients'] }}</dd>
                </div>
            </dl>
        </div>

        <div class="hero__visuel" aria-hidden="true">
            <img src="{{ asset('images/programme-defaut.svg') }}" alt="">
        </div>
    </section>

    <section class="section">
        <div class="section__entete">
            <div>
                <h2>Les programmes du moment</h2>
                <p>Des plans progressifs, du débutant au confirmé.</p>
            </div>
            <a class="lien-fleche" href="{{ route('programmes.index') }}">Voir tout le catalogue →</a>
        </div>

        <div class="grille grille--trois">
            @foreach($programmes as $programme)
                @include('partials.carte-programme')
            @endforeach
        </div>
    </section>

    <section class="section">
        <div class="section__entete">
            <div>
                <h2>Des coachs qui te suivent</h2>
                <p>Spécialités variées, retours réguliers, séances adaptées.</p>
            </div>
            <a class="lien-fleche" href="{{ route('coachs') }}">Rencontrer l’équipe →</a>
        </div>

        <div class="grille grille--trois">
            @foreach($coachs as $coach)
                <x-coach-carte :coach="$coach" />
            @endforeach
        </div>
    </section>

    <section class="section">
        <h2>Comment ça marche</h2>
        <ol class="etapes">
            <li>
                <span class="etapes__numero">1</span>
                <h3>Choisis ton programme</h3>
                <p>Filtre par niveau et trouve le plan qui correspond à ton objectif.</p>
            </li>
            <li>
                <span class="etapes__numero">2</span>
                <h3>Réserve tes séances</h3>
                <p>Ton coach planifie les rendez-vous, tu les retrouves dans ton espace.</p>
            </li>
            <li>
                <span class="etapes__numero">3</span>
                <h3>Suis tes mesures</h3>
                <p>Chaque semaine, note ta charge et ton poids pour visualiser ta progression.</p>
            </li>
        </ol>
    </section>

    @guest
        <section class="appel-action">
            <div>
                <h2>Prêt à commencer dès cette semaine ?</h2>
                <p>Crée ton compte gratuitement et rejoins ton premier programme en deux minutes.</p>
            </div>
            <a class="bouton bouton--contraste" href="{{ route('inscription') }}">Je m’inscris</a>
        </section>
    @endguest
@endsection
