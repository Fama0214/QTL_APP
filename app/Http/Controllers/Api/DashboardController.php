<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Facture;
use App\Models\Produit;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * GET /api/dashboard
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $alertesStock = $user->isGerantOuAdmin()
            ? Produit::whereColumn('quantite_stock', '<=', 'seuil_alerte')->get()
            : collect();

        return response()->json([
            'produitsCount' => Produit::count(),
            'commandesEnAttente' => Commande::where('etat', 'en_attente')->count(),
            'chiffreAffairesMois' => Facture::whereMonth('date_emission', now()->month)
                ->whereYear('date_emission', now()->year)
                ->sum('total'),
            'alertesStock' => $alertesStock,
        ]);
    }

    /**
     * GET /api/stocks/alertes
     * Réservé au Gérant / Administrateur (cf. diagramme de séquence "Alerte de stock").
     */
    public function alertesStock(Request $request)
    {
        if (! $request->user()->isGerantOuAdmin()) {
            return response()->json(['produits' => []]);
        }

        $produits = Produit::whereColumn('quantite_stock', '<=', 'seuil_alerte')->get();

        return response()->json(['produits' => $produits]);
    }
}
