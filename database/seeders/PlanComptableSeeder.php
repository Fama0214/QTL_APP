<?php

namespace Database\Seeders;

use App\Models\CompteComptable;
use Illuminate\Database\Seeder;

/**
 * Extrait du plan comptable SYSCOHADA révisé, limité aux comptes
 * effectivement utilisés par l'application QTL.
 */
class PlanComptableSeeder extends Seeder
{
    public function run(): void
    {
        $comptes = [
            ['code' => '411', 'libelle' => 'Clients', 'classe' => '4'],
            ['code' => '401', 'libelle' => 'Fournisseurs', 'classe' => '4'],
            ['code' => '521', 'libelle' => 'Banques', 'classe' => '5'],
            ['code' => '571', 'libelle' => 'Caisse', 'classe' => '5'],
            ['code' => '601', 'libelle' => 'Achats de marchandises', 'classe' => '6'],
            ['code' => '605', 'libelle' => 'Autres achats (eau, électricité)', 'classe' => '6'],
            ['code' => '622', 'libelle' => 'Locations', 'classe' => '6'],
            ['code' => '624', 'libelle' => 'Transports', 'classe' => '6'],
            ['code' => '628', 'libelle' => 'Autres charges externes', 'classe' => '6'],
            ['code' => '661', 'libelle' => 'Rémunérations du personnel', 'classe' => '6'],
            ['code' => '707', 'libelle' => 'Ventes de marchandises', 'classe' => '7'],
        ];

        foreach ($comptes as $compte) {
            CompteComptable::firstOrCreate(['code' => $compte['code']], $compte);
        }
    }
}
