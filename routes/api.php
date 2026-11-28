<?php

use App\Http\Controllers\Api\AchatController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BonLivraisonController;
use App\Http\Controllers\Api\BoutiqueController;
use App\Http\Controllers\Api\CaisseController;
use App\Http\Controllers\Api\CategorieController;
use App\Http\Controllers\Api\ChargeController;
use App\Http\Controllers\Api\ClientAuthController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\CommandeController;
use App\Http\Controllers\Api\ComptabiliteController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DevisController;
use App\Http\Controllers\Api\FactureController;
use App\Http\Controllers\Api\FournisseurController;
use App\Http\Controllers\Api\InventaireController;
use App\Http\Controllers\Api\MouvementStockController;
use App\Http\Controllers\Api\PersonnelController;
use App\Http\Controllers\Api\PlanComptableController;
use App\Http\Controllers\Api\PointageController;
use App\Http\Controllers\Api\ProduitController;
use App\Http\Controllers\Api\StatistiqueController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — QTL (Quincaillerie Takku Liggey)
| Toutes les routes (hors /login) sont protégées par Sanctum : le frontend
| Angular doit envoyer l'en-tête "Authorization: Bearer {token}".
|--------------------------------------------------------------------------
*/

Route::post('/login', [AuthController::class, 'login']);
Route::get('/categories', [CategorieController::class, 'index']); // public : utilisé aussi par le catalogue client

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/stocks/alertes', [DashboardController::class, 'alertesStock']);

    Route::apiResource('produits', ProduitController::class);
    Route::post('/categories', [CategorieController::class, 'store']);
    Route::apiResource('clients', ClientController::class);

    Route::get('/commandes', [CommandeController::class, 'index']);
    Route::get('/commandes/{commande}', [CommandeController::class, 'show']);
    Route::post('/commandes', [CommandeController::class, 'store']);
    Route::post('/commandes/{commande}/valider', [CommandeController::class, 'valider']);
    Route::post('/commandes/{commande}/annuler', [CommandeController::class, 'annuler']);
    Route::post('/commandes/{commande}/facture', [FactureController::class, 'generer']);

    Route::get('/factures', [FactureController::class, 'index']);
    Route::get('/factures/{facture}/pdf', [FactureController::class, 'telecharger']);

    Route::get('/achats', [AchatController::class, 'index']);
    Route::post('/achats', [AchatController::class, 'store']);

    Route::get('/fournisseurs', [FournisseurController::class, 'index']);
    Route::get('/fournisseurs/{fournisseur}', [FournisseurController::class, 'show']);
    Route::post('/fournisseurs', [FournisseurController::class, 'store']);
    Route::put('/fournisseurs/{fournisseur}', [FournisseurController::class, 'update']);

    Route::get('/personnel', [PersonnelController::class, 'index']);
    Route::get('/personnel/{personnel}', [PersonnelController::class, 'show']);
    Route::post('/personnel', [PersonnelController::class, 'store']);
    Route::put('/personnel/{personnel}', [PersonnelController::class, 'update']);
    Route::post('/personnel/{personnel}/payer-salaire', [PersonnelController::class, 'payerSalaire']);
    Route::delete('/personnel/{personnel}', [PersonnelController::class, 'destroy']);

    // --- Pointage du personnel ---
    Route::get('/pointages', [PointageController::class, 'index']);
    Route::post('/pointages', [PointageController::class, 'store']);
    Route::get('/pointages/historique', [PointageController::class, 'historique']);

    // --- Mouvements de stock & inventaire ---
    Route::get('/stocks/mouvements', [MouvementStockController::class, 'index']);
    Route::post('/stocks/ajustement', [MouvementStockController::class, 'ajuster']);
    Route::get('/inventaire', [InventaireController::class, 'index']);

    // --- Statistiques ---
    Route::get('/statistiques/produits', [StatistiqueController::class, 'produits']);
    Route::get('/statistiques/ventes', [StatistiqueController::class, 'ventes']);
    Route::get('/statistiques/clients', [StatistiqueController::class, 'clients']);
    Route::get('/statistiques/fournisseurs', [StatistiqueController::class, 'fournisseurs']);

    // --- Caisse ---
    Route::get('/caisse/operations', [CaisseController::class, 'index']);
    Route::post('/caisse/operations', [CaisseController::class, 'store']);

    // --- Charges ---
    Route::get('/charges', [ChargeController::class, 'index']);
    Route::post('/charges', [ChargeController::class, 'store']);

    // --- Bons de livraison ---
    Route::get('/bons-livraison', [BonLivraisonController::class, 'index']);
    Route::post('/bons-livraison', [BonLivraisonController::class, 'store']);
    Route::post('/bons-livraison/{bonLivraison}/livrer', [BonLivraisonController::class, 'marquerLivre']);

    // --- Comptabilité ---
    Route::get('/comptabilite/journal', [ComptabiliteController::class, 'journal']);
    Route::get('/comptabilite/etat-ventes', [ComptabiliteController::class, 'etatVentes']);
    Route::get('/comptabilite/grand-livre', [ComptabiliteController::class, 'grandLivre']);
    Route::get('/comptabilite/balance', [ComptabiliteController::class, 'balance']);
    Route::get('/plan-comptable', [PlanComptableController::class, 'index']);

    // --- Devis ---
    Route::get('/devis', [DevisController::class, 'index']);
    Route::post('/devis', [DevisController::class, 'store']);
    Route::post('/devis/{devis}/accepter', [DevisController::class, 'accepter']);
    Route::post('/devis/{devis}/refuser', [DevisController::class, 'refuser']);
    Route::post('/devis/{devis}/convertir', [DevisController::class, 'convertir']);
});

/*
|--------------------------------------------------------------------------
| Espace client en ligne (boutique) — comptes séparés du personnel.
|--------------------------------------------------------------------------
*/

Route::post('/client/inscription', [ClientAuthController::class, 'inscription']);
Route::post('/client/login', [ClientAuthController::class, 'login']);
Route::get('/boutique/produits', [BoutiqueController::class, 'produits']); // catalogue public, sans authentification

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/client/logout', [ClientAuthController::class, 'logout']);
    Route::get('/client/me', [ClientAuthController::class, 'me']);
    Route::get('/boutique/mes-commandes', [BoutiqueController::class, 'mesCommandes']);
    Route::post('/boutique/commandes', [BoutiqueController::class, 'commander']);
});
