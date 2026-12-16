<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Données de démonstration : textes d'exemple, à remplacer par ceux de l'association.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if ($this->db->table('missions')->countAllResults() === 0) {
            foreach (['Collecte solidaire', 'Distribution alimentaire', 'Sensibilisation'] as $titre) {
                $this->db->table('missions')->insert([
                    'titre'         => $titre,
                    'resume'        => 'Exemple de description courte de la mission.',
                    'mise_en_avant' => true,
                ]);
            }
        }
    }
}
