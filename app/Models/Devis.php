<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Devis extends Model
{
    protected $table = 'devis';
    protected $fillable = ['date_devis', 'date_validite', 'statut', 'client_id', 'vendeur_id', 'commande_id'];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function vendeur()
    {
        return $this->belongsTo(Utilisateur::class, 'vendeur_id');
    }

    public function lignes()
    {
        return $this->hasMany(LigneDevis::class);
    }

    public function commande()
    {
        return $this->belongsTo(Commande::class);
    }

    public function calculerTotal(): float
    {
        return $this->lignes->sum(fn ($l) => $l->quantite * $l->prix_unitaire);
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['dateDevis'] = $array['date_devis'] ?? null;
        $array['dateValidite'] = $array['date_validite'] ?? null;
        unset($array['date_devis'], $array['date_validite']);
        return $array;
    }
}
