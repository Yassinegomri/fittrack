@extends('layouts.app')

@section('titre', 'Mes programmes — Espace coach FitTrack')

@section('contenu')
    <header class="entete-page entete-page--ligne">
        <div>
            <p class="surtitre">Espace coach</p>
            <h1>Mes programmes</h1>
            <p>Crée, modifie ou retire les programmes que tu proposes.</p>
        </div>
        <a class="bouton bouton--plein" href="{{ route('coach.programmes.create') }}">Nouveau programme</a>
    </header>

    @if($programmes->isEmpty())
        <div class="etat-vide">
            <h2>Aucun programme pour l’instant</h2>
            <p>Crée ton premier programme pour accueillir des clients.</p>
            <a class="bouton bouton--plein" href="{{ route('coach.programmes.create') }}">Créer un programme</a>
        </div>
    @else
        <div class="carte">
            <table class="tableau">
                <caption class="sr-only">Liste de mes programmes</caption>
                <thead>
                    <tr>
                        <th scope="col">Titre</th>
                        <th scope="col">Niveau</th>
                        <th scope="col">Durée</th>
                        <th scope="col">Rythme</th>
                        <th scope="col">Inscrits</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($programmes as $programme)
                        <tr>
                            <td>
                                <a href="{{ route('programmes.show', $programme) }}">{{ $programme->titre }}</a>
                            </td>
                            <td><span class="etiquette">{{ $programme->niveau }}</span></td>
                            <td>{{ $programme->semaines }} semaines</td>
                            <td>{{ $programme->seances_par_semaine }}/semaine</td>
                            <td>{{ $programme->inscriptions_count }}</td>
                            <td>
                                <span class="actions-ligne">
                                    <a class="bouton bouton--petit bouton--contour" href="{{ route('coach.programmes.edit', $programme) }}">Modifier</a>
                                    <form action="{{ route('coach.programmes.destroy', $programme) }}" method="POST" onsubmit="return confirm('Supprimer ce programme ? Les inscriptions associées seront supprimées.');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="bouton bouton--petit bouton--danger" type="submit">Supprimer</button>
                                    </form>
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $programmes->links('partials.pagination') }}
    @endif
@endsection
