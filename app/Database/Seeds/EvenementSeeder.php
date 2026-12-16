<?php

namespace App\Database\Seeds;

use App\Models\EvenementModel;
use CodeIgniter\Database\Seeder;

/**
 * Événements de démonstration, repris de la maquette et datés autour du jour d'installation.
 */
class EvenementSeeder extends Seeder
{
    public function run(): void
    {
        $evenementModel = new EvenementModel();

        // Ne rien ajouter si des événements existent déjà
        if ($evenementModel->countAllResults() > 0) {
            return;
        }

        $evenementModel->insertBatch([
            [
                'titre'          => 'Collecte solidaire',
                'resume'         => 'Collecte de produits essentiels au Havre.',
                'date_evenement' => date('Y-m-d', strtotime('-7 days')),
                'image'          => 'assets/img/solidarite.jpg',
            ],
            [
                'titre'          => 'Rencontre des bénévoles',
                'resume'         => 'Rencontre des bénévoles et des partenaires.',
                'date_evenement' => date('Y-m-d', strtotime('+3 days')),
                'image'          => 'assets/img/banniere.jpg',
            ],
            [
                'titre'          => 'Soirée solidaire',
                'resume'         => 'Soirée solidaire ouverte à toutes et tous.',
                'date_evenement' => date('Y-m-d', strtotime('+10 days')),
                'image'          => 'assets/img/solidarite.jpg',
            ],
        ]);
    }
}
