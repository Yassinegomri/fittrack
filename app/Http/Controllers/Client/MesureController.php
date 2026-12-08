<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMesureRequest;
use Illuminate\Http\RedirectResponse;

class MesureController extends Controller
{
    public function store(StoreMesureRequest $request): RedirectResponse
    {
        $request->user()->mesures()->updateOrCreate(
            ['semaine' => $request->validated('semaine')],
            [
                'charge_totale' => $request->validated('charge_totale'),
                'poids_kg' => $request->validated('poids_kg'),
            ]
        );

        return redirect()
            ->route('client.tableau-de-bord')
            ->with('succes', 'Ta mesure de la semaine '.$request->validated('semaine').' a été enregistrée.');
    }
}
