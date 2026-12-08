@extends('layouts.app')

@section('titre', 'Mes séances — FitTrack')

@section('contenu')
    <header class="entete-page entete-page--compact">
        <p class="surtitre">Espace client</p>
        <h1>Mes séances</h1>
        <p>Retrouve les rendez-vous à venir et l’historique de tes entraînements.</p>
    </header>

    <section class="section">
        <h2>À venir</h2>

        @if($seancesAVenir->isEmpty())
            <div class="etat-vide etat-vide--petit">
                <p>Aucune séance planifiée. Ton coach t’en proposera bientôt.</p>
            </div>
        @else
            <ul class="cartes-seances">
                @foreach($seancesAVenir as $seance)
                    <li class="carte carte-seance">
                        <div class="carte-seance__date">
                            <span>{{ $seance->planifiee_le->locale('fr')->translatedFormat('D') }}</span>
                            <strong>{{ $seance->planifiee_le->format('d') }}</strong>
                            <span>{{ $seance->planifiee_le->locale('fr')->translatedFormat('M') }}</span>
                        </div>
                        <div>
                            <h3>{{ $seance->titre }}</h3>
                            <p class="aide">{{ $seance->planifiee_le->format('H:i') }} · {{ $seance->duree_minutes }} min · avec {{ $seance->coach->name }}</p>
                        </div>
                        <span class="etiquette">Planifiée</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="section">
        <h2>Historique</h2>

        @if($seancesPassees->isEmpty())
            <div class="etat-vide etat-vide--petit">
                <p>Aucune séance passée pour le moment.</p>
            </div>
        @else
            <div class="carte">
                <table class="tableau">
                    <caption class="sr-only">Historique de mes séances</caption>
                    <thead>
                        <tr>
                            <th scope="col">Date</th>
                            <th scope="col">Séance</th>
                            <th scope="col">Coach</th>
                            <th scope="col">Durée</th>
                            <th scope="col">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($seancesPassees as $seance)
                            <tr>
                                <td>{{ $seance->planifiee_le->format('d/m/Y H:i') }}</td>
                                <td>{{ $seance->titre }}</td>
                                <td>{{ $seance->coach->name }}</td>
                                <td>{{ $seance->duree_minutes }} min</td>
                                <td>
                                    @if($seance->terminee)
                                        <span class="etiquette etiquette--succes">Terminée</span>
                                    @else
                                        <span class="etiquette">Non terminée</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $seancesPassees->links('partials.pagination') }}
        @endif
    </section>
@endsection
