<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Ajoute la description des photos, utilisée comme texte alternatif (KAN-28).
 */
class AjouterDescriptionPhotos extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('photos', [
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('photos', 'description');
    }
}
