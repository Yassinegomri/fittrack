<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfilRequest;
use App\Models\ProfilCoach;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(): View
    {
        $utilisateur = request()->user()->load('profilCoach');

        return view('profil.edit', compact('utilisateur'));
    }

    public function update(UpdateProfilRequest $request): RedirectResponse
    {
        $utilisateur = $request->user();

        $donnees = [
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'telephone' => $request->validated('telephone'),
            'objectif' => $request->validated('objectif'),
        ];

        if ($request->filled('password')) {
            $donnees['password'] = Hash::make($request->validated('password'));
        }

        if ($request->hasFile('avatar')) {
            if ($utilisateur->avatar) {
                Storage::disk('public')->delete($utilisateur->avatar);
            }

            $donnees['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $utilisateur->update($donnees);

        if ($utilisateur->estCoach()) {
            ProfilCoach::updateOrCreate(
                ['user_id' => $utilisateur->id],
                [
                    'specialite' => $request->validated('specialite'),
                    'biographie' => $request->validated('biographie'),
                ]
            );
        }

        return redirect()
            ->route('profil.edit')
            ->with('succes', 'Ton profil a bien été mis à jour.');
    }
}
