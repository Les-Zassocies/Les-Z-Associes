<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreerActualites extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'auto_increment' => true],
            'titre'            => ['type' => 'VARCHAR', 'constraint' => 150],
            'extrait'          => ['type' => 'VARCHAR', 'constraint' => 255],
            'contenu'          => ['type' => 'TEXT', 'null' => true],
            'date_publication' => ['type' => 'DATE'],
            'created_at'       => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at'       => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('date_publication');
        $this->forge->createTable('actualites');
    }

    public function down(): void
    {
        $this->forge->dropTable('actualites');
    }
}
