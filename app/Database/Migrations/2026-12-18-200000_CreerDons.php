<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Table des dons (KAN-49).
 *
 * Aucun paiement n'est traité à ce stade : un don est une intention enregistrée
 * (statut « promesse »). Le statut prépare l'étape de paiement étudiée dans KAN-50.
 * Le montant est stocké en centimes pour éviter les erreurs d'arrondi.
 */
class CreerDons extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'auto_increment' => true],
            'prenom'           => ['type' => 'VARCHAR', 'constraint' => 100],
            'nom'              => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'            => ['type' => 'VARCHAR', 'constraint' => 254],
            'montant_centimes' => ['type' => 'INT'],
            'statut'           => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'promesse'],
            'created_at'       => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at'       => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('dons');
    }

    public function down(): void
    {
        $this->forge->dropTable('dons');
    }
}
