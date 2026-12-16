<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Table des candidatures bénévoles, avec le consentement explicite à la
 * diffusion des photographies (KAN-47).
 */
class CreerCandidaturesBenevoles extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'auto_increment' => true],
            'prenom'              => ['type' => 'VARCHAR', 'constraint' => 100],
            'nom'                 => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'               => ['type' => 'VARCHAR', 'constraint' => 254],
            'telephone'           => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'message'             => ['type' => 'TEXT', 'null' => true],
            // Consentement RGPD à la diffusion des photos : 0 = refusé, 1 = accordé.
            'consentement_photos' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at'          => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at'          => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('candidatures_benevoles');
    }

    public function down(): void
    {
        $this->forge->dropTable('candidatures_benevoles');
    }
}
