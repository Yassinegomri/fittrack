<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProgrammeRequest;
use App\Http\Requests\UpdateProgrammeRequest;
use App\Http\Resources\ProgrammeResource;
use App\Models\Programme;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProgrammeController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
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

        return ProgrammeResource::collection($requete->paginate(10));
    }

    public function show(Programme $programme): ProgrammeResource
    {
        return new ProgrammeResource($programme->load(['coach.profilCoach'])->loadCount('inscriptions'));
    }

    public function store(StoreProgrammeRequest $request): JsonResponse
    {
        $programme = $request->user()->programmes()->create($request->validated());

        return (new ProgrammeResource($programme->load('coach.profilCoach')))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateProgrammeRequest $request, Programme $programme): ProgrammeResource
    {
        $this->authorize('modifier', $programme);

        $programme->update($request->validated());

        return new ProgrammeResource($programme->load('coach.profilCoach'));
    }

    public function destroy(Programme $programme): JsonResponse
    {
        $this->authorize('supprimer', $programme);

        $programme->delete();

        return response()->json(null, 204);
    }
}
