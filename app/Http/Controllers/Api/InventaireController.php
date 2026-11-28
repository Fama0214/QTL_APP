<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produit;

class InventaireController extends Controller
{
    /**
     * GET /api/inventaire
     * État complet de l'inventaire : chaque produit avec sa valeur en stock
     * (quantité × prix d'achat), et une valorisation globale.
     */
    public function index()
    {
        $produits = Produit::with('categorie')->orderBy('designation')->get()->map(function ($p) {
            return [
                'id' => $p->id,
                'reference' => $p->reference,
                'designation' => $p->designation,
                'categorie' => $p->categorie?->nom,
                'quantiteStock' => $p->quantite_stock,
                'seuilAlerte' => $p->seuil_alerte,
                'prixAchat' => (float) $p->prix_achat,
                'prixVente' => (float) $p->prix_vente,
                'valeurStock' => (float) ($p->quantite_stock * $p->prix_achat),
                'enAlerte' => $p->quantite_stock <= $p->seuil_alerte,
            ];
        });

        return response()->json([
            'produits' => $produits,
            'nombreProduits' => $produits->count(),
            'nombreArticlesEnStock' => (int) $produits->sum('quantiteStock'),
            'valeurTotaleStock' => (float) $produits->sum('valeurStock'),
            'nombreProduitsEnAlerte' => $produits->where('enAlerte', true)->count(),
        ]);
    }
}
