<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MouvementStock;
use App\Models\Produit;
use App\Services\StockService;
use Illuminate\Http\Request;

class MouvementStockController extends Controller
{
    /**
     * GET /api/stocks/mouvements
     * Historique des mouvements de stock, filtrable par produit.
     */
    public function index(Request $request)
    {
        $query = MouvementStock::with(['produit', 'utilisateur']);

        if ($produitId = $request->query('produit_id')) {
            $query->where('produit_id', $produitId);
        }

        return response()->json($query->orderByDesc('date_mouvement')->get());
    }

    /**
     * POST /api/stocks/ajustement
     * Ajustement manuel du stock (inventaire physique, casse, correction…).
     */
    public function ajuster(Request $request)
    {
        $data = $request->validate([
            'produit_id' => 'required|exists:produits,id',
            'nouvelle_quantite' => 'required|integer|min:0',
            'motif' => 'required|string',
        ]);

        $produit = Produit::findOrFail($data['produit_id']);
        $ecart = $data['nouvelle_quantite'] - $produit->quantite_stock;

        $produit->update(['quantite_stock' => $data['nouvelle_quantite']]);

        $mouvement = StockService::enregistrerMouvementAjustement(
            $produit,
            $ecart,
            $data['motif'],
            $request->user()->id
        );

        return response()->json($mouvement, 201);
    }
}
