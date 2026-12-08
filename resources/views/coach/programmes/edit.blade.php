@extends('layouts.app')

@section('titre', 'Modifier '.$programme->titre.' — Espace coach FitTrack')

@section('contenu')
    <header class="entete-page entete-page--compact">
        <p class="surtitre">Espace coach</p>
        <h1>Modifier « {{ $programme->titre }} »</h1>
    </header>

    @include('coach.programmes._formulaire')
@endsection
