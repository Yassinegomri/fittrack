@extends('layouts.app')

@section('titre', 'Mes séances — Espace coach FitTrack')

@section('contenu')
    <header class="entete-page entete-page--ligne">
        <div>
            <p class="surtitre">Espace coach</p>
            <h1>Mes séances</h1>
            <p>Planifie, termine ou annule les séances de tes clients.</p>
        </div>
        <a class="bouton bouton--plein" href="{{ route('coach.seances.create') }}">Planifier une séance</a>
    </header>

    @if($seances->isEmpty())
        <div class="etat-vide">
            <h2>Aucune séance</h2>
            <p>Planifie ta première séance avec un client inscrit à l’un de tes programmes.</p>
            <a class="bouton bouton--plein" href="{{ route('coach.seances.create') }}">Planifier une séance</a>
        </div>
    @else
        <div class="carte">
            <table class="tableau">
                <caption class="sr-only">Liste de mes séances</caption>
                <thead>
                    <tr>
                        <th scope="col">Date</th>
                        <th scope="col">Client</th>
                        <th scope="col">Séance</th>
                        <th scope="col">Durée</th>
                        <th scope="col">Statut</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($seances as $seance)
                        <tr>
                            <td>{{ $seance->planifiee_le->format('d/m/Y H:i') }}</td>
                            <td>{{ $seance->client->name }}</td>
                            <td>{{ $seance->titre }}</td>
                            <td>{{ $seance->duree_minutes }} min</td>
                            <td>
                                @if($seance->terminee)
                                    <span class="etiquette etiquette--succes">Terminée</span>
                                @elseif($seance->planifiee_le->isFuture())
                                    <span class="etiquette">Planifiée</span>
                                @else
                                    <span class="etiquette etiquette--danger">En retard</span>
                                @endif
                            </td>
                            <td>
                                <span class="actions-ligne">
                                    @unless($seance->terminee)
                                        <form action="{{ route('coach.seances.terminer', $seance) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button class="bouton bouton--petit bouton--contour" type="submit">Terminer</button>
                                        </form>
                                    @endunless

                                    <form action="{{ route('coach.seances.destroy', $seance) }}" method="POST" onsubmit="return confirm('Annuler cette séance ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="bouton bouton--petit bouton--danger" type="submit">Annuler</button>
                                    </form>
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $seances->links('partials.pagination') }}
    @endif
@endsection
