<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Crée la table des contenus éditables du site (KAN-38).
 *
 * Chaque ligne est un bloc de texte identifié par une clé stable
 * (ex. « association.introduction ») que l'administration peut modifier
 * et que les pages publiques affichent en priorité sur les valeurs par
 * défaut du fichier de configuration.
 */
class CreerContenus extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'auto_increment' => true],
            'cle'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'libelle'    => ['type' => 'VARCHAR', 'constraint' => 150],
            'valeur'     => ['type' => 'TEXT'],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('cle');
        $this->forge->createTable('contenus');
    }

    public function down(): void
    {
        $this->forge->dropTable('contenus');
    }
}
