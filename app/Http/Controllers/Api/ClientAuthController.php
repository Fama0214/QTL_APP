<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ClientAuthController extends Controller
{
    /**
     * POST /api/client/inscription
     * Crée un compte client (ou complète une fiche existante si le
     * téléphone/e-mail correspond déjà à un client connu du magasin).
     */
    public function inscription(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'telephone' => 'required|string',
            'email' => 'required|email|unique:clients,email',
            'motDePasse' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Données invalides.', 'errors' => $validator->errors()], 422);
        }

        $client = Client::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'mot_de_passe' => Hash::make($request->motDePasse),
        ]);

        $token = $client->createToken('qtl-boutique')->plainTextToken;

        return response()->json([
            'token' => $token,
            'client' => $client->only(['id', 'nom', 'prenom', 'email']),
        ], 201);
    }

    /**
     * POST /api/client/login
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'motDePasse' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Données invalides.', 'errors' => $validator->errors()], 422);
        }

        $client = Client::where('email', $request->email)->first();

        if (! $client || ! $client->possedeUnCompte() || ! Hash::check($request->motDePasse, $client->mot_de_passe)) {
            return response()->json(['message' => 'Identifiants incorrects.'], 401);
        }

        $client->tokens()->delete();
        $token = $client->createToken('qtl-boutique')->plainTextToken;

        return response()->json([
            'token' => $token,
            'client' => $client->only(['id', 'nom', 'prenom', 'email']),
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Déconnexion réussie.']);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }
}
