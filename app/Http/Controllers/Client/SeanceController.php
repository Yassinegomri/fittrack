<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeanceController extends Controller
{
    public function index(Request $request): View
    {
        $client = $request->user();

        $seancesAVenir = $client->seancesClient()
            ->with('coach')
            ->where('terminee', false)
            ->where('planifiee_le', '>=', now())
            ->orderBy('planifiee_le')
            ->get();

        $seancesPassees = $client->seancesClient()
            ->with('coach')
            ->where(function ($requete): void {
                $requete->where('terminee', true)
                    ->orWhere('planifiee_le', '<', now());
            })
            ->orderByDesc('planifiee_le')
            ->paginate(10);

        return view('client.seances', compact('seancesAVenir', 'seancesPassees'));
    }
}
