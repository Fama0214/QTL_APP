<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\FacturePdfMail;
use App\Models\Commande;
use App\Models\Facture;
use App\Services\ComptabiliteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class FactureController extends Controller
{
    public function index()
    {
        return response()->json(
            Facture::with('commande.client')->orderByDesc('date_emission')->get()
        );
    }

    /**
     * POST /api/commandes/{commande}/facture
     *
     * Génère la facture PDF d'une commande validée, l'enregistre,
     * déclenche l'écriture comptable et l'encaissement correspondants,
     * puis l'envoie par e-mail au client (Laravel Mail).
     * Reproduit le bloc alt [succès] / [échec] du diagramme de séquence.
     */
    public function generer(Request $request, Commande $commande)
    {
        if ($commande->etat !== 'validee') {
            return response()->json(
                ['message' => 'Seule une commande validée peut être facturée.'],
                422
            );
        }

        if ($commande->facture) {
            return response()->json($commande->facture);
        }

        $commande->load(['client', 'vendeur', 'lignes.produit']);
        $total = $commande->calculerTotal();

        try {
            // --- [succès] génération du PDF ---
            $pdf = Pdf::loadView('pdf.facture', [
                'commande' => $commande,
                'total' => $total,
            ]);

            $nomFichier = 'factures/facture-' . $commande->id . '-' . time() . '.pdf';
            Storage::disk('public')->put($nomFichier, $pdf->output());

            $facture = Facture::create([
                'commande_id' => $commande->id,
                'date_emission' => now()->toDateString(),
                'total' => $total,
                'chemin_pdf' => Storage::disk('public')->url($nomFichier),
                'email_envoye' => false,
            ]);

            ComptabiliteService::enregistrerVente($facture, $request->user()->id);

            // --- envoi de la facture par e-mail (Laravel Mail) ---
            if ($commande->client->email) {
                try {
                    Mail::to($commande->client->email)->send(
                        new FacturePdfMail($commande, Storage::disk('public')->path($nomFichier))
                    );
                    $facture->update(['email_envoye' => true]);
                } catch (\Throwable $mailException) {
                    // L'échec de l'envoi d'e-mail n'annule pas la génération de la facture.
                    report($mailException);
                }
            }

            return response()->json($facture, 201);
        } catch (\Throwable $e) {
            // --- [échec] erreur de génération du PDF ---
            report($e);
            return response()->json(
                ['message' => 'Erreur lors de la génération de la facture.'],
                500
            );
        }
    }

    /**
     * GET /api/factures/{facture}/pdf
     */
    public function telecharger(Facture $facture)
    {
        $path = str_replace(Storage::disk('public')->url(''), '', $facture->chemin_pdf);
        return Storage::disk('public')->download($path, 'facture-' . $facture->id . '.pdf');
    }
}
