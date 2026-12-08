<?php

namespace App\Http\Controllers;

use App\Models\Programme;
use App\Models\Utilisateur;
use Illuminate\View\View;

class PageController extends Controller
{
    public function accueil(): View
    {
        $programmes = Programme::with(['coach.profilCoach'])
            ->withCount('inscriptions')
            ->latest()
            ->take(3)
            ->get();

        $coachs = Utilisateur::where('role', 'coach')
            ->with('profilCoach')
            ->withCount('programmes')
            ->orderByDesc('programmes_count')
            ->orderBy('name')
            ->take(3)
            ->get();

        $statistiques = [
            'programmes' => Programme::count(),
            'coachs' => Utilisateur::where('role', 'coach')->count(),
            'clients' => Utilisateur::where('role', 'client')->count(),
        ];

        return view('accueil', compact('programmes', 'coachs', 'statistiques'));
    }

    public function coachs(): View
    {
        $coachs = Utilisateur::where('role', 'coach')
            ->with('profilCoach')
            ->withCount('programmes')
            ->orderByDesc('programmes_count')
            ->orderBy('name')
            ->paginate(9);

        return view('coachs', compact('coachs'));
    }

    public function aPropos(): View
    {
        return view('a-propos');
    }
}
