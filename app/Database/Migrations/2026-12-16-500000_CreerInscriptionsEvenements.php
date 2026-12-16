<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Table des inscriptions aux événements (KAN-55).
 */
class CreerInscriptionsEvenements extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'auto_increment' => true],
            'evenement_id' => ['type' => 'INT'],
            'prenom'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'nom'          => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'        => ['type' => 'VARCHAR', 'constraint' => 254],
            'created_at'   => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at'   => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['evenement_id', 'email']);
        // Supprimer un événement supprime aussi ses inscriptions
        $this->forge->addForeignKey('evenement_id', 'evenements', 'id', '', 'CASCADE');
        $this->forge->createTable('inscriptions_evenements');
    }

    public function down(): void
    {
        $this->forge->dropTable('inscriptions_evenements');
    }
}
