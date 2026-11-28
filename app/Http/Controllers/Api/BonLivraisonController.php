<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BonLivraison;
use App\Models\Commande;
use Illuminate\Http\Request;

class BonLivraisonController extends Controller
{
    public function index()
    {
        return response()->json(
            BonLivraison::with(['commande.client', 'commande.lignes.produit', 'utilisateur'])
                ->orderByDesc('date_livraison')
                ->get()
        );
    }

    /**
     * POST /api/bons-livraison
     * Génère un bon de livraison pour une commande validée.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'commande_id' => 'required|exists:commandes,id',
        ]);

        $commande = Commande::findOrFail($data['commande_id']);

        if ($commande->etat !== 'validee') {
            return response()->json(
                ['message' => 'Seule une commande validée peut faire l\'objet d\'un bon de livraison.'],
                422
            );
        }

        $bon = BonLivraison::create([
            'commande_id' => $commande->id,
            'date_livraison' => now()->toDateString(),
            'statut' => 'prepare',
            'utilisateur_id' => $request->user()->id,
        ]);

        return response()->json($bon->load(['commande.client', 'commande.lignes.produit']), 201);
    }

    public function marquerLivre(BonLivraison $bonLivraison)
    {
        $bonLivraison->update(['statut' => 'livre']);
        $bonLivraison->commande()->update(['etat' => 'livree']);

        return response()->json($bonLivraison->fresh());
    }
}
