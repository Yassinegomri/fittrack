@extends('layouts.app')

@section('titre', 'Les coachs FitTrack')
@section('meta_description', 'Découvre les coachs certifiés FitTrack : musculation, cardio, yoga, perte de poids et préparation athlétique.')

@section('contenu')
    <header class="entete-page">
        <p class="surtitre">L’équipe</p>
        <h1>Des coachs spécialisés, un seul objectif : te faire progresser</h1>
        <p>Chaque coach conçoit ses programmes et suit ses clients personnellement, semaine après semaine.</p>
    </header>

    @if($coachs->isEmpty())
        <div class="etat-vide">
            <p>Aucun coach n’est disponible pour le moment.</p>
        </div>
    @else
        <div class="grille grille--trois">
            @foreach($coachs as $coach)
                <x-coach-carte :coach="$coach" />
            @endforeach
        </div>

        {{ $coachs->links('partials.pagination') }}
    @endif
@endsection
