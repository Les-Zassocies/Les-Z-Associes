<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Table des demandes d'adhésion (KAN-53).
 */
class CreerAdhesions extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'auto_increment' => true],
            'prenom'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'nom'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 254],
            'telephone'  => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'message'    => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('adhesions');
    }

    public function down(): void
    {
        $this->forge->dropTable('adhesions');
    }
}
