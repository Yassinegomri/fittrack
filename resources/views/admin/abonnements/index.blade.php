@extends('layouts.app')

@section('titre', 'Abonnements — Administration FitTrack')

@section('contenu')
    <header class="entete-page entete-page--ligne">
        <div>
            <p class="surtitre">Administration</p>
            <h1>Abonnements</h1>
            <p>Suivi des formules et des revenus récurrents.</p>
        </div>
        <a class="bouton bouton--contour" href="{{ route('admin.tableau-de-bord') }}">Retour au tableau de bord</a>
    </header>

    <div class="grille grille--trois">
        <x-statistique libelle="Revenu mensuel" :valeur="number_format($revenuMensuel, 2, ',', ' ').' €'" indication="Abonnements actifs" />
        <x-statistique libelle="Abonnements actifs" :valeur="$nombreActifs" indication="Clients facturés" />
        <x-statistique libelle="Résiliés" :valeur="$nombreResilies" indication="Comptes clos" />
    </div>

    <form class="filtres" action="{{ route('admin.abonnements.index') }}" method="GET">
        <div class="champ champ--en-ligne">
            <label for="statut" class="sr-only">Filtrer par statut</label>
            <select id="statut" name="statut">
                <option value="">Tous les statuts</option>
                <option value="actif" @selected(request('statut') === 'actif')>Actif</option>
                <option value="resilie" @selected(request('statut') === 'resilie')>Résilié</option>
            </select>
        </div>

        <button class="bouton bouton--plein" type="submit">Filtrer</button>
    </form>

    @if($abonnements->isEmpty())
        <div class="etat-vide etat-vide--petit">
            <p>Aucun abonnement ne correspond à ce filtre.</p>
        </div>
    @else
        <div class="carte">
            <table class="tableau">
                <caption class="sr-only">Liste des abonnements</caption>
                <thead>
                    <tr>
                        <th scope="col">Client</th>
                        <th scope="col">Formule</th>
                        <th scope="col">Prix mensuel</th>
                        <th scope="col">Statut</th>
                        <th scope="col">Fin</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($abonnements as $abonnement)
                        <tr>
                            <td>
                                <span class="cellule-utilisateur">
                                    <x-avatar :utilisateur="$abonnement->client" :taille="32" />
                                    <span>{{ $abonnement->client->name }}</span>
                                </span>
                            </td>
                            <td>{{ $abonnement->formule }}</td>
                            <td>{{ number_format((float) $abonnement->prix, 2, ',', ' ') }} €</td>
                            <td>
                                <span class="etiquette {{ $abonnement->statut === 'actif' ? 'etiquette--succes' : 'etiquette--danger' }}">
                                    {{ ucfirst($abonnement->statut) }}
                                </span>
                            </td>
                            <td>{{ $abonnement->fin_le?->format('d/m/Y') ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $abonnements->links('partials.pagination') }}
    @endif
@endsection
