<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Achat;
use App\Models\LigneAchat;
use App\Models\Produit;
use App\Services\ComptabiliteService;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AchatController extends Controller
{
    public function index()
    {
        return response()->json(
            Achat::with(['fournisseur', 'gerant', 'lignes.produit'])
                ->orderByDesc('date_achat')
                ->get()
        );
    }

    /**
     * POST /api/achats
     * Enregistre un achat auprès d'un fournisseur, met à jour le stock
     * (avec traçabilité dans mouvements_stock) et génère automatiquement
     * l'écriture comptable et le décaissement correspondants.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'lignes' => 'required|array|min:1',
            'lignes.*.produit_id' => 'required|exists:produits,id',
            'lignes.*.quantite' => 'required|integer|min:1',
            'lignes.*.prixUnitaire' => 'required|numeric|min:0',
        ]);

        $achat = DB::transaction(function () use ($data, $request) {
            $achat = Achat::create([
                'date_achat' => now()->toDateString(),
                'statut' => 'receptionne',
                'fournisseur_id' => $data['fournisseur_id'],
                'gerant_id' => $request->user()->id,
            ]);

            $total = 0;

            foreach ($data['lignes'] as $ligne) {
                LigneAchat::create([
                    'achat_id' => $achat->id,
                    'produit_id' => $ligne['produit_id'],
                    'quantite' => $ligne['quantite'],
                    'prix_unitaire' => $ligne['prixUnitaire'],
                ]);

                $produit = Produit::findOrFail($ligne['produit_id']);

                StockService::enregistrerMouvement(
                    produit: $produit,
                    type: 'entree',
                    quantite: $ligne['quantite'],
                    motif: 'achat',
                    referenceType: 'Achat',
                    referenceId: $achat->id,
                    utilisateurId: $request->user()->id
                );

                $total += $ligne['quantite'] * $ligne['prixUnitaire'];
            }

            ComptabiliteService::enregistrerAchat($achat, $total, $request->user()->id);

            return $achat;
        });

        return response()->json($achat->load(['fournisseur', 'gerant', 'lignes.produit']), 201);
    }
}
