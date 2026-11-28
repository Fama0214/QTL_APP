<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigneDevis extends Model
{
    protected $table = 'lignes_devis';
    protected $fillable = ['devis_id', 'produit_id', 'quantite', 'prix_unitaire'];

    public function devis()
    {
        return $this->belongsTo(Devis::class);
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
