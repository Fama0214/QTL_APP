<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Personnel extends Model
{
    protected $table = 'personnel';
    protected $fillable = ['nom', 'prenom', 'poste', 'salaire', 'telephone', 'administrateur_id'];

    public function administrateur()
    {
        return $this->belongsTo(Utilisateur::class, 'administrateur_id');
    }

    public function pointages()
    {
        return $this->hasMany(Pointage::class);
    }
}
