<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Table des inscrits à la newsletter (KAN-56).
 */
class CreerAbonnesNewsletter extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'auto_increment' => true],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 254],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('abonnes_newsletter');
    }

    public function down(): void
    {
        $this->forge->dropTable('abonnes_newsletter');
    }
}
