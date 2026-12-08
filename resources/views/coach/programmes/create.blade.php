@extends('layouts.app')

@section('titre', 'Nouveau programme — Espace coach FitTrack')

@section('contenu')
    <header class="entete-page entete-page--compact">
        <p class="surtitre">Espace coach</p>
        <h1>Nouveau programme</h1>
        <p>Décris clairement ton programme : il sera visible dans le catalogue public.</p>
    </header>

    @include('coach.programmes._formulaire')
@endsection
