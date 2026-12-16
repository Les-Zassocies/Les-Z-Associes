<?php

namespace App\Database\Seeds;

use App\Models\MissionModel;
use CodeIgniter\Database\Seeder;

/**
 * Missions de démonstration, reprises de la maquette.
 */
class MissionSeeder extends Seeder
{
    public function run(): void
    {
        $missionModel = new MissionModel();

        // Ne rien ajouter si des missions existent déjà
        if ($missionModel->countAllResults() > 0) {
            return;
        }

        $missionModel->insertBatch([
            [
                'titre'         => 'Faire grandir la solidarité',
                'categorie'     => 'mobilisation',
                'resume'        => 'Réunir bénévoles et partenaires autour d’actions communes.',
                'image'         => 'assets/img/solidarite.jpg',
                'mise_en_avant' => true,
            ],
            [
                'titre'         => 'Être là, tout simplement',
                'categorie'     => 'entraide',
                'resume'        => 'Aller à la rencontre des autres et les écouter.',
                'image'         => 'assets/img/solidarite.jpg',
                'mise_en_avant' => true,
            ],
            [
                'titre'         => 'Collecter pour mieux partager',
                'categorie'     => 'collectes',
                'resume'        => 'Alimentation, produits essentiels : se mobiliser pour les autres.',
                'image'         => 'assets/img/solidarite.jpg',
                'mise_en_avant' => true,
            ],
        ]);
    }
}
