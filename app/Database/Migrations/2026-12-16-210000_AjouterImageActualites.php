<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Ajoute une image facultative aux actualités (KAN-30).
 */
class AjouterImageActualites extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('actualites', [
            'image' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('actualites', 'image');
    }
}
