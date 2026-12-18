<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Crée la table des réglages modifiables depuis l'administration (KAN-61).
 *
 * Chaque ligne associe une clé stable (ex. « email », « reseaux.Instagram »)
 * à sa valeur. Sans ligne, le site utilise les valeurs par défaut de Config\Association.
 */
class CreerReglages extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'auto_increment' => true],
            'cle'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'valeur'     => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('cle');
        $this->forge->createTable('reglages');
    }

    public function down(): void
    {
        $this->forge->dropTable('reglages');
    }
}
