<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Programme;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgrammeController extends Controller
{
    public function index(Request $request): View
    {
        $requete = Programme::with(['coach.profilCoach'])
            ->withCount('inscriptions')
            ->latest();

        $terme = trim((string) $request->input('q'));

        if ($terme !== '') {
            $terme = '%'.$terme.'%';

            $requete->where(function ($sousRequete) use ($terme) {
                $sousRequete->where('titre', 'like', $terme)
                    ->orWhere('description', 'like', $terme);
            });
        }

        $niveau = $request->input('niveau');

        if (in_array($niveau, Programme::NIVEAUX, true)) {
            $requete->where('niveau', $niveau);
        }

        $programmes = $requete->paginate(9)->withQueryString();

        return view('programmes.index', [
            'programmes' => $programmes,
            'niveaux' => Programme::NIVEAUX,
        ]);
    }

    public function show(Programme $programme): View
    {
        $programme->load(['coach.profilCoach'])->loadCount('inscriptions');
        $programme->coach->loadCount('programmes');

        $inscription = auth()->user()?->inscriptions()
            ->where('programme_id', $programme->id)
            ->first();

        return view('programmes.show', compact('programme', 'inscription'));
    }

    public function monProgramme(Request $request): View
    {
        $inscription = $request->user()->inscriptions()
            ->with(['programme.coach.profilCoach'])
            ->latest('commence_le')
            ->first();

        return view('client.programme', compact('inscription'));
    }
}
