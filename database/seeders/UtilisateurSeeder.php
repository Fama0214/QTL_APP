<?php

namespace Database\Seeders;

use App\Models\Utilisateur;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UtilisateurSeeder extends Seeder
{
    /**
     * Crée un compte de démonstration par rôle.
     * ⚠️ Mots de passe à changer avant tout déploiement en production.
     */
    public function run(): void
    {
        Utilisateur::create([
            'nom' => 'Admin QTL',
            'email' => 'admin@qtl.sn',
            'mot_de_passe' => Hash::make('password123'),
            'role' => 'administrateur',
        ]);

        Utilisateur::create([
            'nom' => 'Gérant QTL',
            'email' => 'gerant@qtl.sn',
            'mot_de_passe' => Hash::make('password123'),
            'role' => 'gerant',
        ]);

        Utilisateur::create([
            'nom' => 'Vendeur QTL',
            'email' => 'vendeur@qtl.sn',
            'mot_de_passe' => Hash::make('password123'),
            'role' => 'vendeur',
        ]);
    }
}
