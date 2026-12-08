@extends('layouts.app')

@section('titre', 'Mon tableau de bord — FitTrack')

@section('contenu')
    <header class="entete-page entete-page--ligne">
        <div>
            <p class="surtitre">Espace client</p>
            <h1>Bonjour {{ $client->name }}</h1>
            <p>Voici l’état de ta semaine et de ta progression.</p>
        </div>
        <div class="entete-page__actions">
            <a class="bouton bouton--plein" href="{{ route('programmes.index') }}">Changer de programme</a>
            <a class="bouton bouton--contour" href="{{ route('client.seances.index') }}">Mes séances</a>
        </div>
    </header>

    @if(! $inscription)
        <div class="etat-vide">
            <h2>Tu n’as pas encore de programme</h2>
            <p>Choisis un programme dans le catalogue pour commencer ton suivi.</p>
            <a class="bouton bouton--plein" href="{{ route('programmes.index') }}">Parcourir les programmes</a>
        </div>
    @else
        <section class="carte programme-en-cours">
            <img class="programme-en-cours__photo" src="{{ $inscription->programme->urlPhoto() }}" alt="">
            <div class="programme-en-cours__texte">
                <p class="surtitre">Programme en cours</p>
                <h2><a href="{{ route('programmes.show', $inscription->programme) }}">{{ $inscription->programme->titre }}</a></h2>
                <p>
                    Coach {{ $inscription->programme->coach->name }} ·
                    {{ $inscription->programme->niveau }} ·
                    {{ $inscription->programme->seances_par_semaine }} séances/semaine
                </p>

                <div class="barre-progression" role="progressbar" aria-valuenow="{{ $inscription->pourcentage() }}" aria-valuemin="0" aria-valuemax="100">
                    <span style="width: {{ $inscription->pourcentage() }}%"></span>
                </div>
                <p class="barre-progression__legende">
                    Semaine {{ $inscription->semaine_actuelle }} sur {{ $inscription->programme->semaines }}
                    — {{ $inscription->pourcentage() }} %
                </p>
            </div>
            <a class="bouton bouton--contour" href="{{ route('client.programme') }}">Voir le détail</a>
        </section>

        <div class="grille grille--quatre">
            <x-statistique libelle="Semaine actuelle" :valeur="$inscription->semaine_actuelle.'/'.$inscription->programme->semaines" indication="Avancement global {{ $inscription->pourcentage() }} %" />
            <x-statistique libelle="Séances terminées" :valeur="$nombreSeancesTerminees" indication="Depuis le début du suivi" />
            <x-statistique libelle="Charge semaine" :valeur="$chargeSemaine !== null ? $chargeSemaine.' kg' : '—'" :indication="$chargeSemaine !== null ? 'Mesure enregistrée' : 'À renseigner ci-dessous'" />
            <x-statistique libelle="Abonnement" :valeur="$abonnement?->formule ?? 'Aucun'" :indication="$abonnement ? ucfirst($abonnement->statut) : 'Voir avec l’administration'" />
        </div>

        <section class="section">
            <h2>Ma semaine</h2>
            <ol class="bande-semaine">
                @foreach($jours as $jour)
                    <li class="bande-semaine__jour @if($jour['date']->isToday()) bande-semaine__jour--aujourd-hui @endif @if($jour['seances']->isNotEmpty()) bande-semaine__jour--actif @endif">
                        <span class="bande-semaine__libelle">{{ $jour['libelle'] }}</span>
                        <span class="bande-semaine__date">{{ $jour['date']->format('d/m') }}</span>
                        @if($jour['seances']->isEmpty())
                            <span class="bande-semaine__vide">Repos</span>
                        @else
                            @foreach($jour['seances'] as $seance)
                                <span class="bande-semaine__seance" title="{{ $seance->titre }}">{{ $seance->planifiee_le->format('H:i') }} {{ \Illuminate\Support\Str::limit($seance->titre, 14) }}</span>
                            @endforeach
                        @endif
                    </li>
                @endforeach
            </ol>
        </section>

        <div class="deux-colonnes">
            <section class="carte">
                <h2>Progression de la charge</h2>
                @if($mesures->isEmpty())
                    <p class="aide">Aucune mesure enregistrée pour l’instant.</p>
                @else
                    <canvas
                        class="graphique"
                        data-graphique="barres"
                        data-libelles='@json($libellesMesures)'
                        data-valeurs='@json($mesures->pluck('charge_totale')->values())'
                        data-unite="kg"
                        aria-label="Charge totale par semaine"
                        role="img"
                    ></canvas>
                @endif

                <table class="tableau tableau--compact">
                    <caption class="sr-only">Mesures hebdomadaires</caption>
                    <thead>
                        <tr>
                            <th scope="col">Semaine</th>
                            <th scope="col">Charge (kg)</th>
                            <th scope="col">Poids (kg)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mesures->sortByDesc('semaine') as $mesure)
                            <tr>
                                <td>S{{ $mesure->semaine }}</td>
                                <td>{{ $mesure->charge_totale }}</td>
                                <td>{{ $mesure->poids_kg !== null ? $mesure->poids_kg : '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3">Aucune mesure.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <div class="pile">
                <form class="carte formulaire" action="{{ route('client.mesures.store') }}" method="POST">
                    @csrf
                    <h2>Ajouter une mesure</h2>

                    <div class="champ">
                        <label for="semaine">Semaine</label>
                        <input id="semaine" name="semaine" type="number" min="1" max="52" value="{{ old('semaine', $inscription->semaine_actuelle) }}" required>
                    </div>

                    <div class="champ">
                        <label for="charge_totale">Charge totale (kg)</label>
                        <input id="charge_totale" name="charge_totale" type="number" min="0" step="1" value="{{ old('charge_totale') }}" required>
                    </div>

                    <div class="champ">
                        <label for="poids_kg">Poids (kg) <span class="facultatif">(facultatif)</span></label>
                        <input id="poids_kg" name="poids_kg" type="number" min="20" max="400" step="0.1" value="{{ old('poids_kg') }}">
                    </div>

                    <button class="bouton bouton--plein bouton--bloc" type="submit">Enregistrer la mesure</button>
                </form>

                <section class="carte">
                    <h2>Prochaines séances</h2>
                    <ul class="liste-seances">
                        @forelse($seancesAVenir as $seance)
                            <li>
                                <span class="liste-seances__date">{{ $seance->planifiee_le->locale('fr')->translatedFormat('D j M · H:i') }}</span>
                                <strong>{{ $seance->titre }}</strong>
                                <span class="aide">avec {{ $seance->coach->name }} · {{ $seance->duree_minutes }} min</span>
                            </li>
                        @empty
                            <li class="aide">Aucune séance planifiée pour le moment.</li>
                        @endforelse
                    </ul>
                </section>
            </div>
        </div>

        @if($abonnement)
            <section class="carte abonnement-resume">
                <div>
                    <p class="surtitre">Mon abonnement</p>
                    <h2>{{ $abonnement->formule }} — {{ number_format((float) $abonnement->prix, 2, ',', ' ') }} € / mois</h2>
                    <p class="aide">
                        Statut : <span class="etiquette {{ $abonnement->statut === 'actif' ? 'etiquette--succes' : 'etiquette--danger' }}">{{ ucfirst($abonnement->statut) }}</span>
                        @if($abonnement->fin_le)
                            · Fin le {{ $abonnement->fin_le->format('d/m/Y') }}
                        @endif
                    </p>
                </div>
            </section>
        @endif
    @endif
@endsection
