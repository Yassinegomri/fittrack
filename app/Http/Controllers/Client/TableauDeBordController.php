<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class TableauDeBordController extends Controller
{
    public function show(Request $request): View
    {
        $client = $request->user();

        $inscription = $client->inscriptions()
            ->with(['programme.coach.profilCoach'])
            ->latest('commence_le')
            ->first();

        $mesures = $client->mesures()->orderBy('semaine')->get();

        $seancesAVenir = $client->seancesClient()
            ->with('coach')
            ->where('terminee', false)
            ->where('planifiee_le', '>=', now())
            ->orderBy('planifiee_le')
            ->take(5)
            ->get();

        $debutSemaine = Carbon::now()->startOfWeek();
        $finSemaine = Carbon::now()->endOfWeek();

        $seancesSemaine = $client->seancesClient()
            ->whereBetween('planifiee_le', [$debutSemaine, $finSemaine])
            ->get()
            ->groupBy(function ($seance) {
                return $seance->planifiee_le->toDateString();
            });

        $jours = [];

        for ($decalage = 0; $decalage < 7; $decalage++) {
            $jour = $debutSemaine->copy()->addDays($decalage);

            $jours[] = [
                'date' => $jour,
                'libelle' => ucfirst($jour->locale('fr')->dayName),
                'seances' => $seancesSemaine->get($jour->toDateString(), collect()),
            ];
        }

        $libellesMesures = [];

        foreach ($mesures as $mesure) {
            $libellesMesures[] = 'S'.$mesure->semaine;
        }

        $nombreSeancesTerminees = $client->seancesClient()->where('terminee', true)->count();
        $chargeSemaine = $inscription
            ? $mesures->firstWhere('semaine', $inscription->semaine_actuelle)?->charge_totale
            : null;

        $abonnement = $client->abonnement;

        return view('client.tableau-de-bord', compact(
            'client',
            'inscription',
            'mesures',
            'seancesAVenir',
            'jours',
            'libellesMesures',
            'nombreSeancesTerminees',
            'chargeSemaine',
            'abonnement',
        ));
    }
}
