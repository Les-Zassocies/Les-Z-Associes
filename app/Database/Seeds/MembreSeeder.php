<?php

namespace App\Database\Seeds;

use App\Models\MembreModel;
use CodeIgniter\Database\Seeder;

/**
 * Membres fictifs, à remplacer par ceux que l'association communiquera.
 */
class MembreSeeder extends Seeder
{
    public function run(): void
    {
        $membreModel = new MembreModel();

        // Ne rien ajouter si des membres existent déjà
        if ($membreModel->countAllResults() > 0) {
            return;
        }

        $membreModel->insertBatch([
            ['prenom' => 'Prénom', 'nom' => 'Nom 1', 'role' => 'Présidence', 'ordre' => 1],
            ['prenom' => 'Prénom', 'nom' => 'Nom 2', 'role' => 'Trésorerie', 'ordre' => 2],
            ['prenom' => 'Prénom', 'nom' => 'Nom 3', 'role' => 'Secrétariat', 'ordre' => 3],
        ]);
    }
}
