<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\LigneCommande;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Endpoints de l'espace client en ligne : catalogue public et
 * commandes passées directement par le client (sans Vendeur).
 */
class BoutiqueController extends Controller
{
    /**
     * GET /api/boutique/produits
     * Catalogue public : uniquement les informations utiles à un client
     * (pas de prix d'achat, de seuil d'alerte interne, etc.).
     */
    public function produits(Request $request)
    {
        $query = Produit::with('categorie')->where('quantite_stock', '>', 0);

        if ($search = $request->query('q')) {
            $query->where('designation', 'like', "%{$search}%");
        }

        if ($categorieId = $request->query('categorie_id')) {
            $query->where('categorie_id', $categorieId);
        }

        $produits = $query->orderBy('designation')->get()->map(fn ($p) => [
            'id' => $p->id,
            'designation' => $p->designation,
            'categorie' => $p->categorie?->nom,
            'categorie_id' => $p->categorie_id,
            'prixVente' => $p->prix_vente,
            'disponible' => $p->quantite_stock > 0,
            'photo' => $p->photo,
        ]);

        return response()->json($produits);
    }

    /**
     * GET /api/boutique/mes-commandes
     * Historique des commandes du client connecté.
     */
    public function mesCommandes(Request $request)
    {
        $commandes = Commande::with(['lignes.produit', 'facture'])
            ->where('client_id', $request->user()->id)
            ->orderByDesc('date_commande')
            ->get();

        return response()->json($commandes);
    }

    /**
     * POST /api/boutique/commandes
     * Le client passe lui-même sa commande (pas de vendeur_id), en
     * précisant son mode de paiement et ses coordonnées de livraison.
     */
    public function commander(Request $request)
    {
        $data = $request->validate([
            'lignes' => 'required|array|min:1',
            'lignes.*.produit_id' => 'required|exists:produits,id',
            'lignes.*.quantite' => 'required|integer|min:1',
            'mode_paiement' => 'required|in:especes,cheque,virement,mobile_money',
            'adresse_livraison' => 'required|string|max:255',
            'telephone_livraison' => 'required|string|max:30',
        ]);

        $commande = DB::transaction(function () use ($data, $request) {
            $commande = Commande::create([
                'date_commande' => now()->toDateString(),
                'etat' => 'en_attente',
                'client_id' => $request->user()->id,
                'vendeur_id' => null,
                'mode_paiement' => $data['mode_paiement'],
                'adresse_livraison' => $data['adresse_livraison'],
                'telephone_livraison' => $data['telephone_livraison'],
            ]);

            foreach ($data['lignes'] as $ligne) {
                $produit = Produit::findOrFail($ligne['produit_id']);

                if ($produit->quantite_stock < $ligne['quantite']) {
                    abort(422, "Stock insuffisant pour « {$produit->designation} ».");
                }

                LigneCommande::create([
                    'commande_id' => $commande->id,
                    'produit_id' => $produit->id,
                    'quantite' => $ligne['quantite'],
                    'prix_unitaire' => $produit->prix_vente,
                ]);
            }

            return $commande;
        });

        return response()->json($commande->load('lignes.produit'), 201);
    }
}
