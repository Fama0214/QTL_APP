<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompteComptable extends Model
{
    protected $table = 'comptes_comptables';
    protected $fillable = ['code', 'libelle', 'classe'];
    public $timestamps = true;
}
