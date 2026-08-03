<?php

namespace Database\Seeders;

use App\Models\Kart;
use Illuminate\Database\Seeder;

class KartSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            Kart::create([
                'nom' => 'K' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'modele' => 'Sodikart RT8',
                'moteur_type' => '390cv',
                'moteur_serie' => 'MTR-' . (1000 + $i),
                'heures_fonctionnement' => rand(10, 120),
                'heures_depuis_revision' => rand(0, 45),
                'statut' => 'disponible',
                'date_derniere_revision' => now()->subDays(rand(1, 30)),
                'coque_etat' => collect(['bon', 'bon', 'bon', 'moyen'])->random(),
            ]);
        }
    }
}
