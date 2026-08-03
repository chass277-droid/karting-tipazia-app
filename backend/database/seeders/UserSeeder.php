<?php

namespace Database\Seeders;

use App\Models\Personnel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Crée un compte utilisateur de connexion pour chaque rôle applicatif.
     * Mots de passe de test à changer impérativement en production.
     */
    public function run(): void
    {
        $superviseur = Personnel::where('poste', 'superviseur')->first();
        $accueil = Personnel::where('poste', 'accueil')->first();
        $pistard = Personnel::where('poste', 'pistard')->first();
        $mecanicien = Personnel::where('poste', 'mecanicien')->first();

        $comptes = [
            ['name' => 'Superviseur', 'email' => 'superviseur@tipaziaparc.dz', 'role' => 'superviseur', 'personnel_id' => $superviseur?->id],
            ['name' => 'Accueil', 'email' => 'accueil@tipaziaparc.dz', 'role' => 'accueil', 'personnel_id' => $accueil?->id],
            ['name' => 'Pistard', 'email' => 'pistard@tipaziaparc.dz', 'role' => 'pistard', 'personnel_id' => $pistard?->id],
            ['name' => 'Mecanicien', 'email' => 'mecanicien@tipaziaparc.dz', 'role' => 'mecanicien', 'personnel_id' => $mecanicien?->id],
        ];

        foreach ($comptes as $compte) {
            User::create([
                'name' => $compte['name'],
                'email' => $compte['email'],
                'password' => Hash::make('password123'),
                'role' => $compte['role'],
                'personnel_id' => $compte['personnel_id'],
            ]);
        }
    }
}
