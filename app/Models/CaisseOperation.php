<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaisseOperation extends Model
{
    protected $table = 'caisse_operations';
    protected $fillable = [
        'type', 'montant', 'motif', 'mode_paiement', 'reference_type', 'reference_id',
        'utilisateur_id', 'date_operation',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class);
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['dateOperation'] = $array['date_operation'] ?? null;
        $array['referenceType'] = $array['reference_type'] ?? null;
        $array['referenceId'] = $array['reference_id'] ?? null;
        $array['modePaiement'] = $array['mode_paiement'] ?? null;
        unset($array['date_operation'], $array['reference_type'], $array['reference_id'], $array['mode_paiement']);
        return $array;
    }
}
