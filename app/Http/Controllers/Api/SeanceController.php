<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSeanceRequest;
use App\Http\Resources\SeanceResource;
use App\Models\Inscription;
use App\Models\Seance;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\ValidationException;

class SeanceController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $utilisateur = $request->user();

        $requete = Seance::with(['client', 'coach'])->orderBy('planifiee_le');

        if ($utilisateur->estClient()) {
            $requete->where('client_id', $utilisateur->id);
        } elseif ($utilisateur->estCoach()) {
            $requete->where('coach_id', $utilisateur->id);
        }

        return SeanceResource::collection($requete->paginate(20));
    }

    public function store(StoreSeanceRequest $request): JsonResponse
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

        $seance = $request->user()->seancesCoach()->create($donnees);

        return (new SeanceResource($seance->load(['client', 'coach'])))
            ->response()
            ->setStatusCode(201);
    }

    public function terminer(Seance $seance): SeanceResource
    {
        if ($seance->coach_id !== auth()->id()) {
            abort(403, 'Cette séance ne t’appartient pas.');
        }

        $seance->update(['terminee' => true]);

        return new SeanceResource($seance->load(['client', 'coach']));
    }

    public function destroy(Seance $seance): JsonResponse
    {
        $this->authorize('annuler', $seance);

        $seance->delete();

        return response()->json(null, 204);
    }
}
