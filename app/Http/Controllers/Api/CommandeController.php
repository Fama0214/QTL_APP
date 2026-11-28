<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\LigneCommande;
use App\Models\Produit;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommandeController extends Controller
{
    public function index()
    {
        $commandes = Commande::with(['client', 'vendeur', 'lignes.produit', 'facture'])
            ->orderByDesc('date_commande')
            ->get();

        return response()->json($commandes);
    }

    public function show(Commande $commande)
    {
        return response()->json($commande->load(['client', 'vendeur', 'lignes.produit', 'facture']));
    }

    /**
     * POST /api/commandes
     * Enregistre une commande et ses lignes.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'lignes' => 'required|array|min:1',
            'lignes.*.produit_id' => 'required|exists:produits,id',
            'lignes.*.quantite' => 'required|integer|min:1',
            'lignes.*.prixUnitaire' => 'required|numeric|min:0',
        ]);

        $commande = DB::transaction(function () use ($data, $request) {
            $commande = Commande::create([
                'date_commande' => now()->toDateString(),
                'etat' => 'en_attente',
                'client_id' => $data['client_id'],
                'vendeur_id' => $request->user()->id,
            ]);

            foreach ($data['lignes'] as $ligne) {
                LigneCommande::create([
                    'commande_id' => $commande->id,
                    'produit_id' => $ligne['produit_id'],
                    'quantite' => $ligne['quantite'],
                    'prix_unitaire' => $ligne['prixUnitaire'],
                ]);
            }

            return $commande;
        });

        return response()->json($commande->load(['client', 'vendeur', 'lignes.produit']), 201);
    }

    /**
     * POST /api/commandes/{commande}/valider
     * Valide la commande et décrémente le stock des produits commandés.
     */
    public function valider(Request $request, Commande $commande)
    {
        if ($commande->etat !== 'en_attente') {
            return response()->json(['message' => 'Seule une commande en attente peut être validée.'], 422);
        }

        DB::transaction(function () use ($commande, $request) {
            foreach ($commande->lignes as $ligne) {
                $produit = Produit::find($ligne->produit_id);
                if ($produit->quantite_stock < $ligne->quantite) {
                    abort(422, "Stock insuffisant pour le produit {$produit->designation}.");
                }

                StockService::enregistrerMouvement(
                    produit: $produit,
                    type: 'sortie',
                    quantite: $ligne->quantite,
                    motif: 'vente',
                    referenceType: 'Commande',
                    referenceId: $commande->id,
                    // La commande peut avoir été passée directement par un client en ligne
                    // (vendeur_id alors null) : on trace le mouvement avec l'utilisateur qui
                    // valide réellement la commande, jamais avec une valeur nulle.
                    utilisateurId: $request->user()->id
                );
            }
            $commande->update(['etat' => 'validee']);
        });

        return response()->json($commande->fresh()->load(['client', 'vendeur', 'lignes.produit']));
    }

    public function annuler(Commande $commande)
    {
        $commande->update(['etat' => 'annulee']);
        return response()->json($commande);
    }
}
