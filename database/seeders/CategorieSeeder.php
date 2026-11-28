<?php

namespace Database\Seeders;

use App\Models\Categorie;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Matériaux de construction',
            'Quincaillerie générale',
            'Outillage',
            'Plomberie',
            'Électricité',
            'Peinture',
            'Métallurgie',
        ];

        foreach ($categories as $nom) {
            Categorie::firstOrCreate(['nom' => $nom]);
        }
    }
}
