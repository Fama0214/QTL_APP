<?php

namespace App\Services;

use App\Models\Achat;
use App\Models\CaisseOperation;
use App\Models\Charge;
use App\Models\EcritureComptable;
use App\Models\Facture;

/**
 * Centralise la création des écritures comptables (journal débit/crédit,
 * plan de comptes SYSCOHADA simplifié) et des mouvements de caisse
 * associés, déclenchés par les événements commerciaux (vente, achat, charge).
 */
class ComptabiliteService
{
    /** Association catégorie de charge -> compte SYSCOHADA correspondant. */
    private static function compteChargeParCategorie(string $categorie): string
    {
        return match (mb_strtolower($categorie)) {
            'loyer' => '622 — Locations',
            'salaires' => '661 — Rémunérations du personnel',
            'électricité', 'eau' => '605 — Autres achats (eau, électricité)',
            'transport' => '624 — Transports',
            'fournitures' => '605 — Autres achats (fournitures)',
            default => '628 — Autres charges externes',
        };
    }

    public static function enregistrerVente(Facture $facture, int $utilisateurId, string $modePaiement = 'especes'): void
    {
        EcritureComptable::create([
            'date_ecriture' => $facture->date_emission,
            'libelle' => 'Vente — Facture n°' . $facture->id,
            'compte_debit' => '571 — Caisse',
            'compte_credit' => '707 — Ventes de marchandises',
            'montant' => $facture->total,
            'reference_type' => 'Facture',
            'reference_id' => $facture->id,
        ]);

        CaisseOperation::create([
            'type' => 'encaissement',
            'montant' => $facture->total,
            'motif' => 'Encaissement facture n°' . $facture->id,
            'mode_paiement' => $modePaiement,
            'reference_type' => 'Facture',
            'reference_id' => $facture->id,
            'utilisateur_id' => $utilisateurId,
            'date_operation' => $facture->date_emission,
        ]);
    }

    public static function enregistrerAchat(Achat $achat, float $total, int $utilisateurId, string $modePaiement = 'especes'): void
    {
        EcritureComptable::create([
            'date_ecriture' => $achat->date_achat,
            'libelle' => 'Achat — Fournisseur n°' . $achat->fournisseur_id,
            'compte_debit' => '601 — Achats de marchandises',
            'compte_credit' => '571 — Caisse',
            'montant' => $total,
            'reference_type' => 'Achat',
            'reference_id' => $achat->id,
        ]);

        CaisseOperation::create([
            'type' => 'decaissement',
            'montant' => $total,
            'motif' => 'Paiement achat n°' . $achat->id,
            'mode_paiement' => $modePaiement,
            'reference_type' => 'Achat',
            'reference_id' => $achat->id,
            'utilisateur_id' => $utilisateurId,
            'date_operation' => $achat->date_achat,
        ]);
    }

    public static function enregistrerCharge(Charge $charge, string $modePaiement = 'especes'): void
    {
        EcritureComptable::create([
            'date_ecriture' => $charge->date_charge,
            'libelle' => 'Charge — ' . $charge->libelle,
            'compte_debit' => self::compteChargeParCategorie($charge->categorie),
            'compte_credit' => '571 — Caisse',
            'montant' => $charge->montant,
            'reference_type' => 'Charge',
            'reference_id' => $charge->id,
        ]);

        CaisseOperation::create([
            'type' => 'decaissement',
            'montant' => $charge->montant,
            'motif' => 'Paiement charge — ' . $charge->libelle,
            'mode_paiement' => $modePaiement,
            'reference_type' => 'Charge',
            'reference_id' => $charge->id,
            'utilisateur_id' => $charge->utilisateur_id,
            'date_operation' => $charge->date_charge,
        ]);
    }
}
