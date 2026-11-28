<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Personnel;
use App\Models\Pointage;
use Illuminate\Http\Request;

class PointageController extends Controller
{
    /**
     * GET /api/pointages?date=YYYY-MM-DD
     * Liste tout le personnel avec son statut de pointage pour la date
     * demandée (aujourd'hui par défaut).
     */
    public function index(Request $request)
    {
        $date = $request->query('date', now()->toDateString());

        $personnel = Personnel::with(['pointages' => function ($q) use ($date) {
            $q->where('date_pointage', $date);
        }])->orderBy('nom')->get();

        $resultat = $personnel->map(function ($p) use ($date) {
            $pointage = $p->pointages->first();
            return [
                'personnel' => $p->only(['id', 'nom', 'prenom', 'poste']),
                'date' => $date,
                'pointageId' => $pointage?->id,
                'statut' => $pointage?->statut,
                'heureArrivee' => $pointage?->heure_arrivee,
            ];
        });

        return response()->json($resultat);
    }

    /**
     * POST /api/pointages
     * Enregistre (ou met à jour) le pointage du jour pour un employé.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'personnel_id' => 'required|exists:personnel,id',
            'date_pointage' => 'required|date',
            'statut' => 'required|in:present,absent,retard',
            'heure_arrivee' => 'nullable|date_format:H:i',
        ]);

        $pointage = Pointage::updateOrCreate(
            ['personnel_id' => $data['personnel_id'], 'date_pointage' => $data['date_pointage']],
            [
                'statut' => $data['statut'],
                'heure_arrivee' => $data['heure_arrivee'] ?? null,
                'enregistre_par' => $request->user()->id,
            ]
        );

        return response()->json($pointage, 201);
    }

    /**
     * GET /api/pointages/historique?personnel_id=&debut=&fin=
     */
    public function historique(Request $request)
    {
        $query = Pointage::with('personnel')->orderByDesc('date_pointage');

        if ($personnelId = $request->query('personnel_id')) {
            $query->where('personnel_id', $personnelId);
        }
        if ($debut = $request->query('debut')) {
            $query->whereDate('date_pointage', '>=', $debut);
        }
        if ($fin = $request->query('fin')) {
            $query->whereDate('date_pointage', '<=', $fin);
        }

        return response()->json($query->get());
    }
}
