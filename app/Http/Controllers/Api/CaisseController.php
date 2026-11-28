<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CaisseOperation;
use Illuminate\Http\Request;

class CaisseController extends Controller
{
    /**
     * GET /api/caisse/operations
     * Historique des encaissements/décaissements, avec le solde de caisse.
     */
    public function index(Request $request)
    {
        $query = CaisseOperation::with('utilisateur');

        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }

        $operations = $query->orderByDesc('date_operation')->get();

        $totalEncaissements = CaisseOperation::where('type', 'encaissement')->sum('montant');
        $totalDecaissements = CaisseOperation::where('type', 'decaissement')->sum('montant');

        return response()->json([
            'operations' => $operations,
            'solde' => $totalEncaissements - $totalDecaissements,
            'totalEncaissements' => $totalEncaissements,
            'totalDecaissements' => $totalDecaissements,
        ]);
    }

    /**
     * POST /api/caisse/operations
     * Enregistrement manuel d'un encaissement ou décaissement hors vente/achat
     * (ex : dépôt d'espèces, retrait, avance...).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:encaissement,decaissement',
            'montant' => 'required|numeric|min:0',
            'motif' => 'required|string',
            'mode_paiement' => 'required|in:especes,cheque,virement,mobile_money',
            'date_operation' => 'required|date',
        ]);

        $operation = CaisseOperation::create([
            'type' => $data['type'],
            'montant' => $data['montant'],
            'motif' => $data['motif'],
            'mode_paiement' => $data['mode_paiement'],
            'date_operation' => $data['date_operation'],
            'utilisateur_id' => $request->user()->id,
        ]);

        return response()->json($operation, 201);
    }
}
