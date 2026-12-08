<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUtilisateurRequest;
use App\Models\Utilisateur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.connexion');
    }

    public function store(Request $request): RedirectResponse
    {
        $identifiants = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'L’adresse e-mail est obligatoire.',
            'email.email' => 'L’adresse e-mail n’est pas valide.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        if (! Auth::attempt($identifiants, $request->boolean('se_souvenir'))) {
            return back()
                ->withErrors(['email' => 'Ces identifiants ne correspondent à aucun compte.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()
            ->route($request->user()->routeTableauDeBord())
            ->with('succes', 'Content de te revoir, '.$request->user()->name.' !');
    }

    public function createInscription(): View
    {
        return view('auth.inscription');
    }

    public function storeInscription(StoreUtilisateurRequest $request): RedirectResponse
    {
        $utilisateur = Utilisateur::create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'password' => Hash::make($request->validated('password')),
            'role' => 'client',
        ]);

        Auth::login($utilisateur);
        $request->session()->regenerate();

        return redirect()
            ->route('client.tableau-de-bord')
            ->with('succes', 'Bienvenue chez FitTrack, '.$utilisateur->name.' !');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('accueil')
            ->with('succes', 'Tu es maintenant déconnecté.');
    }
}
