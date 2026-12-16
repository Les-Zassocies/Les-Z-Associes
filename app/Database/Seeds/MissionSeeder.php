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
        // Ne rien ajouter si des missions existent déjà
        if ((new MissionModel())->countAllResults() === 0) {
            $this->ajouterMissions();
        }

        $this->completerDetails();
    }

    private function ajouterMissions(): void
    {
        (new MissionModel())->insertBatch([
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

    /**
     * Remplit le détail (KAN-27) des missions de démonstration qui n'en ont pas encore.
     */
    private function completerDetails(): void
    {
        $details = [
            'Faire grandir la solidarité' => [
                'description' => "Texte d’exemple : des bénévoles et des partenaires se retrouvent pour préparer des actions communes.\n\nL’association remplacera ce texte par la présentation de sa mission.",
                'objectifs'   => "Réunir les bénévoles\nFaire connaître l’association",
                'lieux'       => 'Le Havre',
            ],
            'Être là, tout simplement' => [
                'description' => 'Texte d’exemple : aller à la rencontre des personnes, prendre le temps d’écouter et d’échanger.',
                'objectifs'   => "Créer du lien\nRompre l’isolement",
                'lieux'       => 'Le Havre',
            ],
            'Collecter pour mieux partager' => [
                'description' => 'Texte d’exemple : collecter des produits essentiels, les trier puis les distribuer.',
                'objectifs'   => "Collecter des produits essentiels\nLes redistribuer",
                'lieux'       => 'Le Havre et ses environs',
                'resultats'   => 'Exemple de bilan, à remplacer par les résultats réels.',
                'date_debut'  => '2026-11-02',
                'date_fin'    => '2026-11-30',
            ],
        ];

        foreach ($details as $titre => $detail) {
            $this->db->table('missions')->where('titre', $titre)->where('description', null)->update($detail);
        }
    }
}
