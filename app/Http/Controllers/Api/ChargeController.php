<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Charge;
use App\Services\ComptabiliteService;
use Illuminate\Http\Request;

class ChargeController extends Controller
{
    public function index()
    {
        return response()->json(Charge::with('utilisateur')->orderByDesc('date_charge')->get());
    }

    /**
     * POST /api/charges
     * Enregistre une charge (loyer, salaires, électricité…) et déclenche
     * automatiquement l'écriture comptable et le décaissement associés.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'libelle' => 'required|string',
            'montant' => 'required|numeric|min:0',
            'categorie' => 'required|string',
            'date_charge' => 'required|date',
        ]);

        $charge = Charge::create([
            'libelle' => $data['libelle'],
            'montant' => $data['montant'],
            'categorie' => $data['categorie'],
            'date_charge' => $data['date_charge'],
            'utilisateur_id' => $request->user()->id,
        ]);

        ComptabiliteService::enregistrerCharge($charge);

        return response()->json($charge, 201);
    }
}
