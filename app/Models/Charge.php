<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Charge extends Model
{
    protected $table = 'charges';
    protected $fillable = ['libelle', 'montant', 'categorie', 'date_charge', 'utilisateur_id'];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class);
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['dateCharge'] = $array['date_charge'] ?? null;
        unset($array['date_charge']);
        return $array;
    }
}
