<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            ['nom' => 'Amrani', 'prenom' => 'Yasmine', 'est_membre' => true],
            ['nom' => 'Belkacem', 'prenom' => 'Omar', 'est_membre' => false],
            ['nom' => 'Chettouh', 'prenom' => 'Nadia', 'est_membre' => true],
            ['nom' => 'Djaafar', 'prenom' => 'Reda', 'est_membre' => false],
            ['nom' => 'Ferhati', 'prenom' => 'Lina', 'est_membre' => false],
            ['nom' => 'Guerroudj', 'prenom' => 'Anis', 'est_membre' => true],
        ];

        foreach ($clients as $client) {
            Client::create([
                'nom' => $client['nom'],
                'prenom' => $client['prenom'],
                'telephone' => '06' . rand(10000000, 99999999),
                'email' => strtolower($client['prenom'] . '.' . $client['nom']) . '@example.com',
                'date_naissance' => now()->subYears(rand(8, 45))->subDays(rand(0, 365)),
                'est_membre' => $client['est_membre'],
                'date_adhesion' => $client['est_membre'] ? now()->subMonths(rand(1, 12)) : null,
                'total_depense' => rand(0, 20000),
                'points_fidelite' => rand(0, 200),
            ]);
        }
    }
}
