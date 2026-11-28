<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Achat;
use App\Models\Client;
use App\Models\Commande;
use App\Models\Fournisseur;
use App\Models\LigneCommande;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatistiqueController extends Controller
{
    /**
     * GET /api/statistiques/produits
     * Produits les plus vendus (quantité et chiffre d'affaires générés).
     */
    public function produits()
    {
        $stats = LigneCommande::select('produit_id')
            ->selectRaw('SUM(quantite) as quantite_vendue')
            ->selectRaw('SUM(quantite * prix_unitaire) as chiffre_affaires')
            ->groupBy('produit_id')
            ->orderByDesc('quantite_vendue')
            ->with('produit')
            ->limit(20)
            ->get()
            ->map(fn ($l) => [
                'produit' => $l->produit,
                'quantiteVendue' => (int) $l->quantite_vendue,
                'chiffreAffaires' => (float) $l->chiffre_affaires,
            ]);

        return response()->json($stats);
    }

    /**
     * GET /api/statistiques/ventes
     * Évolution des ventes (par jour) sur les 30 derniers jours.
     */
    public function ventes()
    {
        $ventes = Commande::where('etat', '!=', 'annulee')
            ->selectRaw('date_commande, COUNT(*) as nombre_commandes')
            ->where('date_commande', '>=', now()->subDays(30)->toDateString())
            ->groupBy('date_commande')
            ->orderBy('date_commande')
            ->get();

        return response()->json($ventes->map(fn ($v) => [
            'date' => $v->date_commande,
            'nombreCommandes' => (int) $v->nombre_commandes,
        ]));
    }

    /**
     * GET /api/statistiques/clients
     * Classement des clients par volume d'achats.
     */
    public function clients()
    {
        $clients = Client::withCount('commandes')
            ->with(['commandes.lignes'])
            ->get()
            ->map(function ($client) {
                $total = $client->commandes->flatMap->lignes->sum(fn ($l) => $l->quantite * $l->prix_unitaire);
                return [
                    'client' => $client->only(['id', 'nom', 'prenom', 'telephone', 'email']),
                    'nombreCommandes' => $client->commandes_count,
                    'montantTotal' => (float) $total,
                    'derniereCommande' => optional($client->commandes->sortByDesc('date_commande')->first())->date_commande,
                ];
            })
            ->sortByDesc('montantTotal')
            ->values();

        return response()->json($clients);
    }

    /**
     * GET /api/statistiques/fournisseurs
     * Classement des fournisseurs par volume d'achats.
     */
    public function fournisseurs()
    {
        $fournisseurs = Fournisseur::withCount('achats')
            ->with(['achats.lignes'])
            ->get()
            ->map(function ($fournisseur) {
                $total = $fournisseur->achats->flatMap->lignes->sum(fn ($l) => $l->quantite * $l->prix_unitaire);
                return [
                    'fournisseur' => $fournisseur,
                    'nombreAchats' => $fournisseur->achats_count,
                    'montantTotal' => (float) $total,
                    'dernierAchat' => optional($fournisseur->achats->sortByDesc('date_achat')->first())->date_achat,
                ];
            })
            ->sortByDesc('montantTotal')
            ->values();

        return response()->json($fournisseurs);
    }
}
