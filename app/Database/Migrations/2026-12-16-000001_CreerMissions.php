<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreerMissions extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'auto_increment' => true],
            'titre'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'resume'        => ['type' => 'VARCHAR', 'constraint' => 255],
            'image'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'mise_en_avant' => ['type' => 'BOOLEAN', 'default' => false],
            'created_at'    => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at'    => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('missions');
    }

    public function down(): void
    {
        $this->forge->dropTable('missions');
    }
}
