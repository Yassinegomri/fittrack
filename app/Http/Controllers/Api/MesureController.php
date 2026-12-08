<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMesureRequest;
use App\Http\Resources\MesureResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MesureController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return MesureResource::collection(
            $request->user()->mesures()->orderBy('semaine')->get()
        );
    }

    public function store(StoreMesureRequest $request): JsonResponse
    {
        $mesure = $request->user()->mesures()->updateOrCreate(
            ['semaine' => $request->validated('semaine')],
            [
                'charge_totale' => $request->validated('charge_totale'),
                'poids_kg' => $request->validated('poids_kg'),
            ]
        );

        return (new MesureResource($mesure))->response()->setStatusCode(201);
    }
}
