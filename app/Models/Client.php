<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Client extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'clients';
    protected $fillable = ['nom', 'prenom', 'telephone', 'email', 'mot_de_passe', 'photo'];
    protected $hidden = ['mot_de_passe'];

    public function getAuthPassword()
    {
        return $this->mot_de_passe;
    }

    public function commandes()
    {
        return $this->hasMany(Commande::class);
    }

    /**
     * Un client n'a de compte que s'il a défini un mot de passe
     * (sinon sa fiche n'existe que côté gestion interne, créée par un Vendeur).
     */
    public function possedeUnCompte(): bool
    {
        return ! is_null($this->mot_de_passe);
    }
}
