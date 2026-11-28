<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $table = 'factures';
    protected $fillable = ['commande_id', 'date_emission', 'total', 'chemin_pdf', 'email_envoye'];

    public function commande()
    {
        return $this->belongsTo(Commande::class);
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['dateEmission'] = $array['date_emission'] ?? null;
        $array['cheminPDF'] = $array['chemin_pdf'] ?? null;
        $array['emailEnvoye'] = $array['email_envoye'] ?? null;
        unset($array['date_emission'], $array['chemin_pdf'], $array['email_envoye']);
        return $array;
    }
}
