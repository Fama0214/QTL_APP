<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EcritureComptable extends Model
{
    protected $table = 'ecritures_comptables';
    protected $fillable = [
        'date_ecriture', 'libelle', 'compte_debit', 'compte_credit',
        'montant', 'reference_type', 'reference_id',
    ];

    public function toArray()
    {
        $array = parent::toArray();
        $array['dateEcriture'] = $array['date_ecriture'] ?? null;
        $array['compteDebit'] = $array['compte_debit'] ?? null;
        $array['compteCredit'] = $array['compte_credit'] ?? null;
        $array['referenceType'] = $array['reference_type'] ?? null;
        $array['referenceId'] = $array['reference_id'] ?? null;
        unset($array['date_ecriture'], $array['compte_debit'], $array['compte_credit'], $array['reference_type'], $array['reference_id']);
        return $array;
    }
}
