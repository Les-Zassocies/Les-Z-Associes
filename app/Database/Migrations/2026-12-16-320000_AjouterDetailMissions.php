<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Ajoute le contenu détaillé des missions (KAN-27). Tout est facultatif.
 */
class AjouterDetailMissions extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('missions', [
            'description' => ['type' => 'TEXT', 'null' => true],
            'objectifs'   => ['type' => 'TEXT', 'null' => true],
            'lieux'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'resultats'   => ['type' => 'TEXT', 'null' => true],
            'date_debut'  => ['type' => 'DATE', 'null' => true],
            'date_fin'    => ['type' => 'DATE', 'null' => true],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('missions', ['description', 'objectifs', 'lieux', 'resultats', 'date_debut', 'date_fin']);
    }
}
