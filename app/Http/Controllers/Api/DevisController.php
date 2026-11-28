<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Devis;
use App\Models\LigneCommande;
use App\Models\LigneDevis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DevisController extends Controller
{
    public function index()
    {
        return response()->json(
            Devis::with(['client', 'vendeur', 'lignes.produit'])->orderByDesc('date_devis')->get()
        );
    }

    /**
     * POST /api/devis
     * Crée un devis (première étape de la chaîne devis -> commande ->
     * bon de livraison -> facture).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'date_validite' => 'required|date',
            'lignes' => 'required|array|min:1',
            'lignes.*.produit_id' => 'required|exists:produits,id',
            'lignes.*.quantite' => 'required|integer|min:1',
            'lignes.*.prixUnitaire' => 'required|numeric|min:0',
        ]);

        $devis = DB::transaction(function () use ($data, $request) {
            $devis = Devis::create([
                'date_devis' => now()->toDateString(),
                'date_validite' => $data['date_validite'],
                'statut' => 'en_attente',
                'client_id' => $data['client_id'],
                'vendeur_id' => $request->user()->id,
            ]);

            foreach ($data['lignes'] as $ligne) {
                LigneDevis::create([
                    'devis_id' => $devis->id,
                    'produit_id' => $ligne['produit_id'],
                    'quantite' => $ligne['quantite'],
                    'prix_unitaire' => $ligne['prixUnitaire'],
                ]);
            }

            return $devis;
        });

        return response()->json($devis->load(['client', 'vendeur', 'lignes.produit']), 201);
    }

    public function accepter(Devis $devis)
    {
        $devis->update(['statut' => 'accepte']);
        return response()->json($devis->fresh());
    }

    public function refuser(Devis $devis)
    {
        $devis->update(['statut' => 'refuse']);
        return response()->json($devis->fresh());
    }

    /**
     * POST /api/devis/{devis}/convertir
     * Transforme un devis accepté en commande, sans ressaisie des lignes.
     */
    public function convertir(Request $request, Devis $devis)
    {
        if ($devis->statut !== 'accepte') {
            return response()->json(['message' => 'Seul un devis accepté peut être converti en commande.'], 422);
        }

        $commande = DB::transaction(function () use ($devis, $request) {
            $commande = Commande::create([
                'date_commande' => now()->toDateString(),
                'etat' => 'en_attente',
                'client_id' => $devis->client_id,
                'vendeur_id' => $request->user()->id,
            ]);

            foreach ($devis->lignes as $ligne) {
                LigneCommande::create([
                    'commande_id' => $commande->id,
                    'produit_id' => $ligne->produit_id,
                    'quantite' => $ligne->quantite,
                    'prix_unitaire' => $ligne->prix_unitaire,
                ]);
            }

            $devis->update(['statut' => 'converti', 'commande_id' => $commande->id]);

            return $commande;
        });

        return response()->json($commande->load(['client', 'vendeur', 'lignes.produit']), 201);
    }
}
