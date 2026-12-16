<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Ajoute la catégorie aux missions (KAN-26).
 */
class AjouterCategorieMissions extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('missions', [
            'categorie' => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'mobilisation'],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('missions', 'categorie');
    }
}
