@extends('layouts.app')

@section('titre', 'Catalogue des programmes — FitTrack')
@section('meta_description', 'Parcours les programmes FitTrack par niveau : débutant, intermédiaire ou avancé, en musculation, cardio, mobilité et plus encore.')

@section('contenu')
    <header class="entete-page">
        <p class="surtitre">Catalogue</p>
        <h1>Trouve le programme qui te ressemble</h1>
        <p>Chaque programme précise son niveau, sa durée et son rythme hebdomadaire pour t’aider à choisir.</p>
    </header>

    <form class="filtres" action="{{ route('programmes.index') }}" method="GET" role="search">
        <div class="champ champ--en-ligne">
            <label for="q" class="sr-only">Rechercher un programme</label>
            <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Rechercher un programme…">
        </div>

        <div class="champ champ--en-ligne">
            <label for="niveau" class="sr-only">Filtrer par niveau</label>
            <select id="niveau" name="niveau">
                <option value="">Tous les niveaux</option>
                @foreach($niveaux as $niveau)
                    <option value="{{ $niveau }}" @selected(request('niveau') === $niveau)>{{ $niveau }}</option>
                @endforeach
            </select>
        </div>

        <button class="bouton bouton--plein" type="submit">Filtrer</button>

        @if(request()->hasAny(['q', 'niveau']))
            <a class="bouton bouton--fantome" href="{{ route('programmes.index') }}">Réinitialiser</a>
        @endif
    </form>

    @if($programmes->isEmpty())
        <div class="etat-vide">
            <h2>Aucun programme ne correspond</h2>
            <p>Essaie un autre mot-clé ou retire le filtre de niveau.</p>
            <a class="bouton bouton--contour" href="{{ route('programmes.index') }}">Voir tous les programmes</a>
        </div>
    @else
        <p class="compteur">{{ $programmes->total() }} programme{{ $programmes->total() > 1 ? 's' : '' }} trouvé{{ $programmes->total() > 1 ? 's' : '' }}</p>

        <div class="grille grille--trois">
            @foreach($programmes as $programme)
                @include('partials.carte-programme')
            @endforeach
        </div>

        {{ $programmes->links('partials.pagination') }}
    @endif
@endsection
