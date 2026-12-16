<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Crée la table des membres de l'association (KAN-24).
 */
class CreerMembres extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'auto_increment' => true],
            'prenom'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'nom'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'role'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'photo'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'ordre'      => ['type' => 'INT', 'default' => 0],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('membres');
    }

    public function down(): void
    {
        $this->forge->dropTable('membres');
    }
}
