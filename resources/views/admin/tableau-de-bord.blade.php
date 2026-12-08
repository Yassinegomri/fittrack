@extends('layouts.app')

@section('titre', 'Administration — FitTrack')

@section('contenu')
    <header class="entete-page entete-page--ligne">
        <div>
            <p class="surtitre">Administration</p>
            <h1>Tableau de bord</h1>
            <p>Vue d’ensemble de la plateforme FitTrack.</p>
        </div>
        <div class="entete-page__actions">
            <a class="bouton bouton--plein" href="{{ route('admin.utilisateurs.index') }}">Gérer les utilisateurs</a>
            <a class="bouton bouton--contour" href="{{ route('admin.abonnements.index') }}">Voir les abonnements</a>
        </div>
    </header>

    <div class="grille grille--quatre">
        <x-statistique libelle="Clients" :valeur="$statistiques['clients']" indication="Comptes membres" />
        <x-statistique libelle="Coachs" :valeur="$statistiques['coachs']" indication="Comptes coach" />
        <x-statistique libelle="Programmes" :valeur="$statistiques['programmes']" indication="Catalogue total" />
        <x-statistique libelle="Inscriptions" :valeur="$statistiques['inscriptions']" indication="Toutes inscriptions" />
    </div>

    <div class="deux-colonnes">
        <section class="carte">
            <h2>Inscriptions par mois</h2>
            <p class="aide">Six derniers mois</p>

            <canvas
                class="graphique"
                data-graphique="barres"
                data-libelles='@json($libelles)'
                data-valeurs='@json($valeurs)'
                data-unite="inscription(s)"
                aria-label="Nombre d’inscriptions par mois"
                role="img"
            ></canvas>
        </section>

        <div class="pile">
            <section class="carte">
                <h2>Revenu mensuel récurrent</h2>
                <p class="valeur-importante">{{ number_format($revenuMensuel, 2, ',', ' ') }} €</p>
                <p class="aide">Somme des abonnements actifs.</p>

                <ul class="liste-repartition">
                    @forelse($abonnementsParFormule as $formule => $total)
                        <li>
                            <span>{{ $formule }}</span>
                            <strong>{{ $total }}</strong>
                        </li>
                    @empty
                        <li class="aide">Aucun abonnement actif.</li>
                    @endforelse
                </ul>
            </section>

            <section class="carte">
                <h2>Derniers inscrits</h2>

                <ul class="liste-utilisateurs">
                    @forelse($derniersInscrits as $inscrit)
                        <li>
                            <x-avatar :utilisateur="$inscrit" :taille="36" />
                            <span>
                                <strong>{{ $inscrit->name }}</strong>
                                <span class="aide">{{ $inscrit->email }}</span>
                            </span>
                            <span class="etiquette">{{ $inscrit->abonnement?->formule ?? 'Sans abonnement' }}</span>
                        </li>
                    @empty
                        <li class="aide">Aucun client inscrit.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </div>
@endsection
