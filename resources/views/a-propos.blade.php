@extends('layouts.app')

@section('titre', 'À propos de FitTrack')
@section('meta_description', 'FitTrack est une plateforme de coaching sportif en ligne qui réunit programmes structurés, coachs certifiés et suivi des progrès.')

@section('contenu')
    <header class="entete-page">
        <p class="surtitre">À propos</p>
        <h1>Le sport qui s’adapte à ta vie</h1>
        <p>FitTrack est né d’un constat simple : progresser demande de la structure, du suivi et de la régularité.</p>
    </header>

    <div class="prose">
        <h2>Notre mission</h2>
        <p>
            Rendre le coaching accessible à toutes et à tous, sans jargon ni promesses irréalistes.
            Un programme clair, des séances planifiées, des mesures simples : voilà ce qui fait la différence
            sur le long terme.
        </p>

        <h2>Comment nous travaillons</h2>
        <ul>
            <li>Des programmes construits par des coachs certifiés, adaptés à chaque niveau.</li>
            <li>Des séances planifiées directement avec ton coach, dans ton espace personnel.</li>
            <li>Un suivi hebdomadaire de ta charge d’entraînement et de ton poids.</li>
            <li>Un tableau de bord unique pour visualiser ta progression.</li>
        </ul>

        <h2>Nos valeurs</h2>
        <div class="grille grille--trois">
            <article class="carte">
                <h3>Régularité</h3>
                <p>Mieux vaut trois séances tenues qu’un pic d’intensité abandonné.</p>
            </article>
            <article class="carte">
                <h3>Sécurité</h3>
                <p>Des progressions maîtrisées, respectueuses de ton corps et de ton niveau.</p>
            </article>
            <article class="carte">
                <h3>Transparence</h3>
                <p>Des données mesurables, pas de résultats magiques.</p>
            </article>
        </div>

        <h2>Une question ?</h2>
        <p>
            Écris à <a href="mailto:contact@fittrack.test">contact@fittrack.test</a> ou crée ton compte pour
            échanger directement avec un coach.
        </p>
    </div>
@endsection
