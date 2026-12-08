<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSeanceRequest;
use App\Models\Inscription;
use App\Models\Seance;
use App\Models\Utilisateur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SeanceController extends Controller
{
    public function index(Request $request): View
    {
        $seances = $request->user()->seancesCoach()
            ->with('client')
            ->orderByDesc('planifiee_le')
            ->paginate(12);

        return view('coach.seances.index', compact('seances'));
    }

    public function create(Request $request): View
    {
        $programmes = $request->user()->programmes()->pluck('id')->toArray();

        $clients = Utilisateur::whereIn(
            'id',
            Inscription::whereIn('programme_id', $programmes)->pluck('client_id')->toArray()
        )
            ->orderBy('name')
            ->get();

        return view('coach.seances.planifier', compact('clients'));
    }

    public function store(StoreSeanceRequest $request): RedirectResponse
    {
        $donnees = $request->validated();
        $programmes = $request->user()->programmes()->pluck('id')->toArray();

        $appartient = Inscription::where('client_id', $donnees['client_id'])
            ->whereIn('programme_id', $programmes)
            ->exists();

        if (! $appartient) {
            throw ValidationException::withMessages([
                'client_id' => 'Ce client ne suit aucun de tes programmes.',
            ]);
        }

        $donnees['terminee'] = false;

        $request->user()->seancesCoach()->create($donnees);

        return redirect()
            ->route('coach.seances.index')
            ->with('succes', 'La séance a été planifiée.');
    }

    public function terminer(Seance $seance): RedirectResponse
    {
        if ($seance->coach_id !== auth()->id()) {
            abort(403, 'Cette séance ne t’appartient pas.');
        }

        $seance->update(['terminee' => true]);

        return redirect()
            ->route('coach.seances.index')
            ->with('succes', 'La séance a été marquée comme terminée.');
    }

    public function destroy(Seance $seance): RedirectResponse
    {
        $this->authorize('annuler', $seance);

        $seance->delete();

        return redirect()
            ->route('coach.seances.index')
            ->with('succes', 'La séance a été annulée.');
    }
}
