<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pointage extends Model
{
    protected $table = 'pointages';
    protected $fillable = ['personnel_id', 'date_pointage', 'statut', 'heure_arrivee', 'enregistre_par'];

    public function personnel()
    {
        return $this->belongsTo(Personnel::class);
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['datePointage'] = $array['date_pointage'] ?? null;
        $array['heureArrivee'] = $array['heure_arrivee'] ?? null;
        unset($array['date_pointage'], $array['heure_arrivee']);
        return $array;
    }
}
