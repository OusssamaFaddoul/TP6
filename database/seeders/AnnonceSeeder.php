<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Annonce;

class AnnonceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Annonce::create([
            'titre' => 'Appartement moderne',
            'description' => 'Bel appartement neuf',
            'type' => 'Appartement',
            'ville' => 'Casablanca',
            'superficie' => 120,
            'neuf' => true,
            'prix' => 950000
        ]);
    }
}
