<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Crée la table des missions de l'association (KAN-26).
 */
class CreerTableMissions extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'titre'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'categorie'  => ['type' => 'VARCHAR', 'constraint' => 50],
            'resume'     => ['type' => 'VARCHAR', 'constraint' => 255],
            'image'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('missions');
    }

    public function down(): void
    {
        $this->forge->dropTable('missions');
    }
}
