<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Utilisateur extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'utilisateurs';

    protected $fillable = ['nom', 'email', 'mot_de_passe', 'role'];

    protected $hidden = ['mot_de_passe'];

    // Laravel s'attend par défaut à une colonne "password" : on la fait
    // pointer vers "mot_de_passe" pour rester cohérent avec le modèle du mémoire.
    public function getAuthPassword()
    {
        return $this->mot_de_passe;
    }

    public function commandes()
    {
        return $this->hasMany(Commande::class, 'vendeur_id');
    }

    public function personnelGere()
    {
        return $this->hasMany(Personnel::class, 'administrateur_id');
    }

    public function achats()
    {
        return $this->hasMany(Achat::class, 'gerant_id');
    }

    public function isGerantOuAdmin(): bool
    {
        return in_array($this->role, ['gerant', 'administrateur']);
    }
}
