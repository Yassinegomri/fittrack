<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Inscription;
use App\Models\Programme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InscriptionController extends Controller
{
    public function store(Request $request, Programme $programme): RedirectResponse
    {
        $existe = $request->user()->inscriptions()
            ->where('programme_id', $programme->id)
            ->exists();

        if ($existe) {
            return back()->with('erreur', 'Tu es déjà inscrit à ce programme.');
        }

        $request->user()->inscriptions()->create([
            'programme_id' => $programme->id,
            'semaine_actuelle' => 1,
            'commence_le' => now()->toDateString(),
        ]);

        return redirect()
            ->route('client.tableau-de-bord')
            ->with('succes', 'Tu es inscrit au programme « '.$programme->titre.' ». Bon entraînement !');
    }

    public function destroy(Request $request, Inscription $inscription): RedirectResponse
    {
        if ($inscription->client_id !== $request->user()->id) {
            abort(403, 'Cette inscription ne t’appartient pas.');
        }

        $inscription->delete();

        return redirect()
            ->route('client.tableau-de-bord')
            ->with('succes', 'Tu as quitté le programme.');
    }
}
