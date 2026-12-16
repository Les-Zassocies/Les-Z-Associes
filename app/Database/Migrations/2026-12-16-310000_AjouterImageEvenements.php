<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Ajoute une photo facultative aux événements (fil défilant, KAN-29).
 */
class AjouterImageEvenements extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('evenements', [
            'image' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('evenements', 'image');
    }
}
