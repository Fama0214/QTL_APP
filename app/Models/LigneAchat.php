<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigneAchat extends Model
{
    protected $table = 'lignes_achat';
    protected $fillable = ['achat_id', 'produit_id', 'quantite', 'prix_unitaire'];

    public function achat()
    {
        return $this->belongsTo(Achat::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['prixUnitaire'] = $array['prix_unitaire'] ?? null;
        unset($array['prix_unitaire']);
        return $array;
    }
}
