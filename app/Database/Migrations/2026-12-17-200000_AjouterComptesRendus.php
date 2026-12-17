<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Ajoute le compte rendu des événements passés et ses photos (KAN-31).
 */
class AjouterComptesRendus extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('evenements', [
            'compte_rendu' => ['type' => 'TEXT', 'null' => true],
        ]);

        $this->forge->addField([
            'id'           => ['type' => 'INT', 'auto_increment' => true],
            'evenement_id' => ['type' => 'INT'],
            'chemin'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'description'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'   => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at'   => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('evenement_id');
        $this->forge->addForeignKey('evenement_id', 'evenements', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('photos_evenements');
    }

    public function down(): void
    {
        $this->forge->dropTable('photos_evenements');
        $this->forge->dropColumn('evenements', 'compte_rendu');
    }
}
