<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Config\Association;

/**
 * Initialise les contenus textuels éditables de la page Présentation (KAN-38).
 *
 * Les valeurs de départ reprennent celles du fichier de configuration
 * App\Config\Association ; l'administration peut ensuite les modifier.
 * N'insère que les clés absentes pour rester rejouable sans écraser les
 * textes déjà personnalisés.
 */
class ContenuSeeder extends Seeder
{
    public function run(): void
    {
        $association = config(Association::class);

        $contenus = [
            [
                'cle'     => 'association.introduction',
                'libelle' => 'Présentation — phrase d’introduction',
                'valeur'  => $association->introduction,
            ],
            [
                'cle'     => 'association.titreHistoire',
                'libelle' => 'Présentation — titre « Nos origines »',
                'valeur'  => $association->titreHistoire,
            ],
            [
                'cle'     => 'association.introductionObjectifs',
                'libelle' => 'Présentation — introduction des objectifs',
                'valeur'  => $association->introductionObjectifs,
            ],
            [
                'cle'     => 'association.introductionMembres',
                'libelle' => 'Présentation — introduction des membres',
                'valeur'  => $association->introductionMembres,
            ],
            [
                'cle'     => 'association.introductionRemerciements',
                'libelle' => 'Présentation — introduction des remerciements',
                'valeur'  => $association->introductionRemerciements,
            ],
            [
                'cle'     => 'association.titreActions',
                'libelle' => 'Présentation — titre de la bande « Nos actions »',
                'valeur'  => $association->titreActions,
            ],
        ];

        foreach ($association->remerciements as $cle => $remerciement) {
            $contenus[] = [
                'cle'     => 'association.remerciements.' . $cle,
                'libelle' => 'Présentation — remerciements : ' . $remerciement['titre'],
                'valeur'  => $remerciement['texte'],
            ];
        }

        $table = $this->db->table('contenus');
        $date  = date('Y-m-d H:i:s');

        foreach ($contenus as $contenu) {
            $existe = $table->where('cle', $contenu['cle'])->countAllResults();

            if ($existe === 0) {
                $table->insert($contenu + ['created_at' => $date, 'updated_at' => $date]);
            }
        }
    }
}
