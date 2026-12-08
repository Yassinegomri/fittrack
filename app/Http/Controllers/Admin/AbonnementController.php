<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Abonnement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AbonnementController extends Controller
{
    public function index(Request $request): View
    {
        $requete = Abonnement::with('client')->latest();

        $statut = $request->input('statut');

        if ($statut) {
            $requete->where('statut', $statut);
        }

        $abonnements = $requete->paginate(15)->withQueryString();

        $revenuMensuel = (float) Abonnement::where('statut', 'actif')->sum('prix');
        $nombreActifs = Abonnement::where('statut', 'actif')->count();
        $nombreResilies = Abonnement::where('statut', 'resilie')->count();

        return view('admin.abonnements.index', compact(
            'abonnements',
            'revenuMensuel',
            'nombreActifs',
            'nombreResilies',
        ));
    }
}
