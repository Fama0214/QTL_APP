<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $table = 'produits';

    protected $fillable = [
        'reference', 'designation', 'categorie_id',
        'prix_achat', 'prix_vente', 'quantite_stock', 'seuil_alerte', 'photo',
    ];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function lignesCommande()
    {
        return $this->hasMany(LigneCommande::class);
    }

    public function lignesAchat()
    {
        return $this->hasMany(LigneAchat::class);
    }

    public function estEnAlerte(): bool
    {
        return $this->quantite_stock <= $this->seuil_alerte;
    }

    /**
     * Le frontend Angular attend du camelCase (prixVente, quantiteStock…)
     * alors que les colonnes de la base sont en snake_case : on renomme
     * ici les clés avant de renvoyer le JSON.
     */
    public function toArray()
    {
        $array = parent::toArray();
        $array['prixAchat'] = $array['prix_achat'] ?? null;
        $array['prixVente'] = $array['prix_vente'] ?? null;
        $array['quantiteStock'] = $array['quantite_stock'] ?? null;
        $array['seuilAlerte'] = $array['seuil_alerte'] ?? null;
        unset($array['prix_achat'], $array['prix_vente'], $array['quantite_stock'], $array['seuil_alerte']);
        return $array;
    }
}
