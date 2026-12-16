<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Crée la table des événements de l'association (KAN-29).
 */
class CreerEvenements extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'auto_increment' => true],
            'titre'          => ['type' => 'VARCHAR', 'constraint' => 150],
            'resume'         => ['type' => 'VARCHAR', 'constraint' => 255],
            'date_evenement' => ['type' => 'DATE'],
            'created_at'     => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at'     => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('date_evenement');
        $this->forge->createTable('evenements');
    }

    public function down(): void
    {
        $this->forge->dropTable('evenements');
    }
}
