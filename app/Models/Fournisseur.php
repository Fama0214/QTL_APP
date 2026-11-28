<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    protected $table = 'fournisseurs';
    protected $fillable = ['nom', 'contact', 'adresse'];

    public function achats()
    {
        return $this->hasMany(Achat::class);
    }
}
