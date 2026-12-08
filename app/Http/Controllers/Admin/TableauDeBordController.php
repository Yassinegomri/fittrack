<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Abonnement;
use App\Models\Inscription;
use App\Models\Programme;
use App\Models\Utilisateur;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class TableauDeBordController extends Controller
{
    public function show(): View
    {
        $statistiques = [
            'clients' => Utilisateur::where('role', 'client')->count(),
            'coachs' => Utilisateur::where('role', 'coach')->count(),
            'programmes' => Programme::count(),
            'inscriptions' => Inscription::count(),
        ];

        $revenuMensuel = (float) Abonnement::where('statut', 'actif')->sum('prix');

        $derniersInscrits = Utilisateur::where('role', 'client')
            ->with('abonnement')
            ->latest()
            ->take(5)
            ->get();

        $abonnementsParFormule = Abonnement::where('statut', 'actif')
            ->selectRaw('formule, count(*) as total')
            ->groupBy('formule')
            ->pluck('total', 'formule');

        [$libelles, $valeurs] = $this->inscriptionsParMois();

        return view('admin.tableau-de-bord', compact(
            'statistiques',
            'revenuMensuel',
            'derniersInscrits',
            'abonnementsParFormule',
            'libelles',
            'valeurs',
        ));
    }

    private function inscriptionsParMois(): array
    {
        $libelles = [];
        $valeurs = [];

        for ($recul = 5; $recul >= 0; $recul--) {
            $mois = Carbon::now()->subMonths($recul);

            $libelles[] = ucfirst($mois->locale('fr')->translatedFormat('M Y'));
            $valeurs[] = Inscription::whereYear('created_at', $mois->year)
                ->whereMonth('created_at', $mois->month)
                ->count();
        }

        return [$libelles, $valeurs];
    }
}
