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
        // Ne rien ajouter si des événements existent déjà
        if ((new EvenementModel())->countAllResults() === 0) {
            $this->ajouterEvenements();
        }

        // Compte rendu d'exemple (KAN-31), sans écraser un texte déjà saisi
        $this->db->table('evenements')
            ->where('titre', 'Collecte solidaire')
            ->where('compte_rendu', null)
            ->update(['compte_rendu' => "Texte d’exemple : des bénévoles ont collecté et trié des produits essentiels.\n\nL’association remplacera ce texte par son compte rendu."]);
    }

    private function ajouterEvenements(): void
    {
        (new EvenementModel())->insertBatch([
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
