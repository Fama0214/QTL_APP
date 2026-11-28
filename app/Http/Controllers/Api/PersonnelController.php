<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Charge;
use App\Models\Personnel;
use App\Services\ComptabiliteService;
use Illuminate\Http\Request;

class PersonnelController extends Controller
{
    public function index()
    {
        return response()->json(Personnel::orderBy('nom')->get());
    }

    public function show(Personnel $personnel)
    {
        return response()->json($personnel);
    }

    /**
     * Réservé à l'Administrateur (cf. cas d'utilisation "Gérer le personnel").
     */
    public function store(Request $request)
    {
        if ($request->user()->role !== 'administrateur') {
            return response()->json(['message' => 'Action réservée à l\'administrateur.'], 403);
        }

        $data = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'poste' => 'required|string',
            'salaire' => 'nullable|numeric|min:0',
            'telephone' => 'required|string',
        ]);

        $data['administrateur_id'] = $request->user()->id;

        return response()->json(Personnel::create($data), 201);
    }

    public function update(Request $request, Personnel $personnel)
    {
        if ($request->user()->role !== 'administrateur') {
            return response()->json(['message' => 'Action réservée à l\'administrateur.'], 403);
        }

        $data = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'poste' => 'required|string',
            'salaire' => 'nullable|numeric|min:0',
            'telephone' => 'required|string',
        ]);

        $personnel->update($data);

        return response()->json($personnel);
    }

    /**
     * POST /api/personnel/{personnel}/payer-salaire
     * Enregistre le paiement du salaire mensuel comme une charge (catégorie
     * "Salaires"), ce qui déclenche automatiquement l'écriture comptable
     * et le décaissement en caisse correspondants.
     */
    public function payerSalaire(Request $request, Personnel $personnel)
    {
        if ($request->user()->role !== 'administrateur') {
            return response()->json(['message' => 'Action réservée à l\'administrateur.'], 403);
        }

        if (! $personnel->salaire) {
            return response()->json(['message' => 'Aucun salaire renseigné pour cet employé.'], 422);
        }

        $charge = Charge::create([
            'libelle' => 'Salaire — ' . $personnel->nom . ' ' . $personnel->prenom . ' (' . now()->translatedFormat('F Y') . ')',
            'montant' => $personnel->salaire,
            'categorie' => 'Salaires',
            'date_charge' => now()->toDateString(),
            'utilisateur_id' => $request->user()->id,
        ]);

        ComptabiliteService::enregistrerCharge($charge);

        return response()->json($charge, 201);
    }

    public function destroy(Request $request, Personnel $personnel)
    {
        if ($request->user()->role !== 'administrateur') {
            return response()->json(['message' => 'Action réservée à l\'administrateur.'], 403);
        }

        $personnel->delete();
        return response()->json(null, 204);
    }
}
