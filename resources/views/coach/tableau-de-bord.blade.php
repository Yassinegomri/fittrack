@extends('layouts.app')

@section('titre', 'Espace coach — FitTrack')

@section('contenu')
    <header class="entete-page entete-page--ligne">
        <div>
            <p class="surtitre">Espace coach</p>
            <h1>Bonjour {{ $coach->name }}</h1>
            <p>Voici l’activité de tes programmes et de tes clients.</p>
        </div>
        <div class="entete-page__actions">
            <a class="bouton bouton--plein" href="{{ route('coach.programmes.create') }}">Nouveau programme</a>
            <a class="bouton bouton--contour" href="{{ route('coach.seances.create') }}">Planifier une séance</a>
        </div>
    </header>

    <div class="grille grille--quatre">
        <x-statistique libelle="Clients suivis" :valeur="$nombreClients" indication="Inscrits à tes programmes" />
        <x-statistique libelle="Programmes" :valeur="$programmes->count()" indication="Publiés par toi" />
        <x-statistique libelle="Séances cette semaine" :valeur="$seancesSemaine" indication="Toutes séances confondues" />
        <x-statistique libelle="Séances terminées" :valeur="$seancesTerminees" indication="Depuis le début" />
    </div>

    <div class="deux-colonnes">
        <section class="carte">
            <div class="carte__entete">
                <h2>Mes programmes</h2>
                <a class="lien-fleche" href="{{ route('coach.programmes.index') }}">Gérer →</a>
            </div>

            @if($programmes->isEmpty())
                <p class="aide">Tu n’as pas encore créé de programme.</p>
            @else
                <table class="tableau tableau--compact">
                    <caption class="sr-only">Mes programmes</caption>
                    <thead>
                        <tr>
                            <th scope="col">Programme</th>
                            <th scope="col">Niveau</th>
                            <th scope="col">Inscrits</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($programmes as $programme)
                            <tr>
                                <td>{{ $programme->titre }}</td>
                                <td><span class="etiquette">{{ $programme->niveau }}</span></td>
                                <td>{{ $programme->inscriptions_count }}</td>
                                <td><a class="lien-fleche" href="{{ route('coach.programmes.edit', $programme) }}">Modifier</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>

        <section class="carte">
            <div class="carte__entete">
                <h2>Prochaines séances</h2>
                <a class="lien-fleche" href="{{ route('coach.seances.index') }}">Tout voir →</a>
            </div>

            <ul class="liste-seances">
                @forelse($seancesAVenir as $seance)
                    <li>
                        <span class="liste-seances__date">{{ $seance->planifiee_le->locale('fr')->translatedFormat('D j M · H:i') }}</span>
                        <strong>{{ $seance->titre }}</strong>
                        <span class="aide">avec {{ $seance->client->name }} · {{ $seance->duree_minutes }} min</span>
                    </li>
                @empty
                    <li class="aide">Aucune séance à venir.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <section class="section">
        <div class="carte__entete">
            <h2>Mes clients</h2>
        </div>

        @if($inscriptions->isEmpty())
            <div class="etat-vide etat-vide--petit">
                <p>Aucun client inscrit à tes programmes pour l’instant.</p>
            </div>
        @else
            <div class="carte">
                <table class="tableau">
                    <caption class="sr-only">Clients inscrits à mes programmes</caption>
                    <thead>
                        <tr>
                            <th scope="col">Client</th>
                            <th scope="col">Programme</th>
                            <th scope="col">Semaine</th>
                            <th scope="col">Abonnement</th>
                            <th scope="col">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($inscriptions as $inscription)
                            <tr>
                                <td>
                                    <span class="cellule-utilisateur">
                                        <x-avatar :utilisateur="$inscription->client" :taille="32" />
                                        <span>{{ $inscription->client->name }}</span>
                                    </span>
                                </td>
                                <td>{{ $inscription->programme->titre }}</td>
                                <td>{{ $inscription->semaine_actuelle }} / {{ $inscription->programme->semaines }}</td>
                                <td>{{ $inscription->client->abonnement?->formule ?? '—' }}</td>
                                <td>
                                    @if($inscription->client->abonnement?->statut === 'actif')
                                        <span class="etiquette etiquette--succes">Actif</span>
                                    @elseif($inscription->client->abonnement)
                                        <span class="etiquette etiquette--danger">{{ ucfirst($inscription->client->abonnement->statut) }}</span>
                                    @else
                                        <span class="etiquette">Sans abonnement</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
