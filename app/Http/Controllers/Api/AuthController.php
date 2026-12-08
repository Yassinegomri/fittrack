<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UtilisateurResource;
use App\Models\Utilisateur;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function connecter(Request $request): JsonResponse
    {
        $donnees = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'L’adresse e-mail est obligatoire.',
            'email.email' => 'L’adresse e-mail n’est pas valide.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        $utilisateur = Utilisateur::where('email', $donnees['email'])->first();

        if (! $utilisateur || ! Hash::check($donnees['password'], $utilisateur->password)) {
            return response()->json(['message' => 'Les identifiants sont incorrects.'], 422);
        }

        return response()->json([
            'token' => $utilisateur->createToken('api-fittrack')->plainTextToken,
            'utilisateur' => new UtilisateurResource($utilisateur->load('profilCoach')),
        ]);
    }

    public function deconnecter(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Tu es déconnecté.']);
    }

    public function profil(Request $request): JsonResource
    {
        return new UtilisateurResource($request->user()->load('profilCoach'));
    }
}
