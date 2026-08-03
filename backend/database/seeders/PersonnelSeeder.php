<?php

namespace Database\Seeders;

use App\Models\Personnel;
use Illuminate\Database\Seeder;

class PersonnelSeeder extends Seeder
{
    public function run(): void
    {
        $employes = [
            // 3 mécaniciens
            ['nom' => 'Bensalem', 'prenom' => 'Karim', 'poste' => 'mecanicien'],
            ['nom' => 'Haddad', 'prenom' => 'Yacine', 'poste' => 'mecanicien'],
            ['nom' => 'Cherif', 'prenom' => 'Amine', 'poste' => 'mecanicien'],
            // 5 pistards
            ['nom' => 'Meziane', 'prenom' => 'Sofiane', 'poste' => 'pistard'],
            ['nom' => 'Boudiaf', 'prenom' => 'Riad', 'poste' => 'pistard'],
            ['nom' => 'Kaci', 'prenom' => 'Lamine', 'poste' => 'pistard'],
            ['nom' => 'Ferhat', 'prenom' => 'Nassim', 'poste' => 'pistard'],
            ['nom' => 'Belaid', 'prenom' => 'Walid', 'poste' => 'pistard'],
            // 1 accueil/caisse
            ['nom' => 'Bouzid', 'prenom' => 'Amina', 'poste' => 'accueil'],
            // 1 superviseur
            ['nom' => 'Zerrouki', 'prenom' => 'Chafik', 'poste' => 'superviseur'],
        ];

        foreach ($employes as $index => $employe) {
            Personnel::create([
                'nom' => $employe['nom'],
                'prenom' => $employe['prenom'],
                'poste' => $employe['poste'],
                'salaire_mensuel' => Personnel::SALAIRES_DEFAUT[$employe['poste']],
                'email' => strtolower($employe['prenom'] . '.' . $employe['nom']) . '@tipaziaparc.dz',
                'telephone' => '05' . rand(50000000, 59999999),
                'date_embauche' => now()->subMonths(rand(1, 24)),
                'statut' => 'actif',
            ]);
        }
    }
}
