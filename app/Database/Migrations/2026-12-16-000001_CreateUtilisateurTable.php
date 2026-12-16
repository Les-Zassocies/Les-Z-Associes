<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Table des utilisateurs de l'espace d'administration (KAN-35).
 *
 * Le mot de passe est stocké sous forme de hachage (password_hash),
 * jamais en clair.
 */
class CreateUtilisateurTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'identifiant' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'mot_de_passe' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'nom' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('identifiant');
        $this->forge->createTable('utilisateur');
    }

    public function down(): void
    {
        $this->forge->dropTable('utilisateur');
    }
}
