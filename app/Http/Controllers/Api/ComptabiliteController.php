<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EcritureComptable;
use App\Models\Facture;
use Illuminate\Http\Request;

class ComptabiliteController extends Controller
{
    /**
     * GET /api/comptabilite/journal
     * Journal comptable simplifié (débit/crédit), filtrable par période.
     */
    public function journal(Request $request)
    {
        $query = EcritureComptable::query();

        if ($debut = $request->query('debut')) {
            $query->whereDate('date_ecriture', '>=', $debut);
        }
        if ($fin = $request->query('fin')) {
            $query->whereDate('date_ecriture', '<=', $fin);
        }

        return response()->json($query->orderByDesc('date_ecriture')->get());
    }

    /**
     * GET /api/comptabilite/etat-ventes
     * État des ventes sur une période (par défaut le mois en cours).
     */
    public function etatVentes(Request $request)
    {
        $debut = $request->query('debut', now()->startOfMonth()->toDateString());
        $fin = $request->query('fin', now()->endOfMonth()->toDateString());

        $factures = Facture::with('commande.client')
            ->whereDate('date_emission', '>=', $debut)
            ->whereDate('date_emission', '<=', $fin)
            ->orderBy('date_emission')
            ->get();

        return response()->json([
            'periode' => ['debut' => $debut, 'fin' => $fin],
            'nombreVentes' => $factures->count(),
            'chiffreAffaires' => $factures->sum('total'),
            'factures' => $factures,
        ]);
    }

    /**
     * GET /api/comptabilite/grand-livre
     * Détail des écritures regroupées par compte (débit et crédit).
     */
    public function grandLivre(Request $request)
    {
        $ecritures = EcritureComptable::orderBy('date_ecriture')->get();
        $comptes = [];

        foreach ($ecritures as $e) {
            foreach ([['compte' => $e->compte_debit, 'sens' => 'debit'], ['compte' => $e->compte_credit, 'sens' => 'credit']] as $mouvement) {
                $compte = $mouvement['compte'];
                if (! isset($comptes[$compte])) {
                    $comptes[$compte] = ['compte' => $compte, 'mouvements' => [], 'totalDebit' => 0, 'totalCredit' => 0];
                }
                $comptes[$compte]['mouvements'][] = [
                    'date' => $e->date_ecriture,
                    'libelle' => $e->libelle,
                    'sens' => $mouvement['sens'],
                    'montant' => (float) $e->montant,
                ];
                if ($mouvement['sens'] === 'debit') {
                    $comptes[$compte]['totalDebit'] += $e->montant;
                } else {
                    $comptes[$compte]['totalCredit'] += $e->montant;
                }
            }
        }

        return response()->json(array_values($comptes));
    }

    /**
     * GET /api/comptabilite/balance
     * Balance générale : total débit/crédit et solde par compte.
     */
    public function balance()
    {
        $ecritures = EcritureComptable::all();
        $comptes = [];

        foreach ($ecritures as $e) {
            foreach ([[$e->compte_debit, 'debit'], [$e->compte_credit, 'credit']] as [$compte, $sens]) {
                if (! isset($comptes[$compte])) {
                    $comptes[$compte] = ['compte' => $compte, 'totalDebit' => 0, 'totalCredit' => 0];
                }
                $comptes[$compte][$sens === 'debit' ? 'totalDebit' : 'totalCredit'] += $e->montant;
            }
        }

        $balance = array_map(function ($c) {
            $c['solde'] = $c['totalDebit'] - $c['totalCredit'];
            return $c;
        }, array_values($comptes));

        return response()->json($balance);
    }
}
