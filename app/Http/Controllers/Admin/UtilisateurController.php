<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUtilisateurRequest;
use App\Models\ProfilCoach;
use App\Models\Utilisateur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UtilisateurController extends Controller
{
    public function index(Request $request): View
    {
        $requete = Utilisateur::with('profilCoach')->latest();

        $role = $request->input('role');

        if ($role) {
            $requete->where('role', $role);
        }

        $recherche = trim((string) $request->input('q'));

        if ($recherche !== '') {
            $terme = '%'.$recherche.'%';

            $requete->where(function ($sousRequete) use ($terme) {
                $sousRequete->where('name', 'like', $terme)
                    ->orWhere('email', 'like', $terme);
            });
        }

        $utilisateurs = $requete->paginate(15)->withQueryString();

        return view('admin.utilisateurs.index', compact('utilisateurs'));
    }

    public function store(StoreUtilisateurRequest $request): RedirectResponse
    {
        $role = $request->validated('role') ?? 'client';

        $utilisateur = Utilisateur::create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'password' => Hash::make($request->validated('password')),
            'role' => $role,
        ]);

        if ($role === 'coach') {
            ProfilCoach::create([
                'user_id' => $utilisateur->id,
                'specialite' => $request->validated('specialite') ?: 'Général',
                'note' => 5,
            ]);
        }

        return redirect()
            ->route('admin.utilisateurs.index')
            ->with('succes', 'Le compte de '.$utilisateur->name.' a été créé.');
    }
}
