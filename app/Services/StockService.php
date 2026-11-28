<?php

namespace App\Services;

use App\Models\MouvementStock;
use App\Models\Produit;

class StockService
{
    /**
     * Enregistre un mouvement de stock (entrée, sortie ou ajustement) et
     * met à jour la quantité en stock du produit concerné.
     */
    public static function enregistrerMouvement(
        Produit $produit,
        string $type,
        int $quantite,
        string $motif,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?int $utilisateurId = null
    ): MouvementStock {
        if ($type === 'entree') {
            $produit->increment('quantite_stock', $quantite);
        } elseif ($type === 'sortie') {
            $produit->decrement('quantite_stock', $quantite);
        }
        // 'ajustement' : la quantité en stock est déjà positionnée par l'appelant.

        return MouvementStock::create([
            'produit_id' => $produit->id,
            'type' => $type,
            'quantite' => $quantite,
            'motif' => $motif,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'utilisateur_id' => $utilisateurId,
            'date_mouvement' => now(),
        ]);
    }

    /**
     * Enregistre un mouvement de type "ajustement" (inventaire physique,
     * casse, correction) : la quantité en stock a déjà été positionnée par
     * l'appelant, on ne fait ici que tracer l'écart dans l'historique.
     */
    public static function enregistrerMouvementAjustement(
        Produit $produit,
        int $ecart,
        string $motif,
        int $utilisateurId
    ): MouvementStock {
        return MouvementStock::create([
            'produit_id' => $produit->id,
            'type' => 'ajustement',
            'quantite' => $ecart,
            'motif' => $motif,
            'utilisateur_id' => $utilisateurId,
            'date_mouvement' => now(),
        ]);
    }
}
