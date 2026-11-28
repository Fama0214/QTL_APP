<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BonLivraison extends Model
{
    protected $table = 'bons_livraison';
    protected $fillable = ['commande_id', 'date_livraison', 'statut', 'utilisateur_id'];

    public function commande()
    {
        return $this->belongsTo(Commande::class);
    }

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class);
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['dateLivraison'] = $array['date_livraison'] ?? null;
        unset($array['date_livraison']);
        return $array;
    }
}
