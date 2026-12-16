<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Photos rattachées aux missions, pour la mini-galerie (KAN-37).
 *
 * Chaque photo référence une mission ; la suppression d'une mission
 * entraîne la suppression de ses photos (ON DELETE CASCADE).
 */
class CreerPhotos extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'auto_increment' => true],
            'mission_id'   => ['type' => 'INT'],
            'chemin'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'nom_original' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'   => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at'   => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('mission_id');
        $this->forge->addForeignKey('mission_id', 'missions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('photos');
    }

    public function down(): void
    {
        $this->forge->dropTable('photos');
    }
}
