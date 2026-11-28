<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $table = 'commandes';
    protected $fillable = [
        'date_commande', 'etat', 'client_id', 'vendeur_id',
        'mode_paiement', 'adresse_livraison', 'telephone_livraison',
    ];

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
        return $this->hasMany(LigneCommande::class);
    }

    public function facture()
    {
        return $this->hasOne(Facture::class);
    }

    public function calculerTotal(): float
    {
        return $this->lignes->sum(fn ($l) => $l->quantite * $l->prix_unitaire);
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['dateCommande'] = $array['date_commande'] ?? null;
        $array['modePaiement'] = $array['mode_paiement'] ?? null;
        $array['adresseLivraison'] = $array['adresse_livraison'] ?? null;
        $array['telephoneLivraison'] = $array['telephone_livraison'] ?? null;
        unset($array['date_commande'], $array['mode_paiement'], $array['adresse_livraison'], $array['telephone_livraison']);
        return $array;
    }
}
