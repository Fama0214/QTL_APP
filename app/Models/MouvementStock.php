<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MouvementStock extends Model
{
    protected $table = 'mouvements_stock';
    protected $fillable = [
        'produit_id', 'type', 'quantite', 'motif',
        'reference_type', 'reference_id', 'utilisateur_id', 'date_mouvement',
    ];

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class);
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['dateMouvement'] = $array['date_mouvement'] ?? null;
        $array['referenceType'] = $array['reference_type'] ?? null;
        $array['referenceId'] = $array['reference_id'] ?? null;
        unset($array['date_mouvement'], $array['reference_type'], $array['reference_id']);
        return $array;
    }
}
