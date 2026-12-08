<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Inscription;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class TableauDeBordController extends Controller
{
    public function show(Request $request): View
    {
        $coach = $request->user();

        $programmes = $coach->programmes()
            ->withCount('inscriptions')
            ->latest()
            ->get();

        $programmesIds = $programmes->pluck('id')->toArray();

        $inscriptions = Inscription::whereIn('programme_id', $programmesIds)
            ->with(['client.abonnement', 'programme'])
            ->latest()
            ->get();

        $seancesAVenir = $coach->seancesCoach()
            ->with('client')
            ->where('terminee', false)
            ->where('planifiee_le', '>=', now())
            ->orderBy('planifiee_le')
            ->take(5)
            ->get();

        $seancesSemaine = $coach->seancesCoach()
            ->whereBetween('planifiee_le', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->count();

        $seancesTerminees = $coach->seancesCoach()->where('terminee', true)->count();

        $nombreClients = $inscriptions->pluck('client_id')->unique()->count();

        return view('coach.tableau-de-bord', compact(
            'coach',
            'programmes',
            'inscriptions',
            'seancesAVenir',
            'seancesSemaine',
            'seancesTerminees',
            'nombreClients',
        ));
    }
}
