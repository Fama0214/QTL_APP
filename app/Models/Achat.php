<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achat extends Model
{
    protected $table = 'achats';
    protected $fillable = ['date_achat', 'statut', 'fournisseur_id', 'gerant_id'];

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function gerant()
    {
        return $this->belongsTo(Utilisateur::class, 'gerant_id');
    }

    public function lignes()
    {
        return $this->hasMany(LigneAchat::class);
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['dateAchat'] = $array['date_achat'] ?? null;
        unset($array['date_achat']);
        return $array;
    }
}
