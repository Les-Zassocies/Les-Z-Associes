<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Contenus textuels éditables depuis l'administration (KAN-38).
 *
 * Chaque enregistrement associe une clé stable à un libellé lisible et à
 * la valeur affichée côté public. Le libellé et la clé sont fixés par le
 * seeder ; l'administration ne modifie que la valeur.
 */
class ContenuModel extends Model
{
    protected $table         = 'contenus';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['cle', 'libelle', 'valeur'];
    protected $useTimestamps = true;

    // Seule la valeur est modifiable depuis l'administration (KAN-38).
    protected $validationRules = [
        'valeur' => 'required|max_length[5000]',
    ];

    protected $validationMessages = [
        'valeur' => [
            'required'   => 'Le texte est obligatoire.',
            'max_length' => 'Le texte ne doit pas dépasser 5000 caractères.',
        ],
    ];

    /**
     * Retourne les contenus sous forme de table clé => valeur.
     *
     * Permet aux pages publiques de récupérer un texte par sa clé, avec
     * un repli éventuel sur une valeur par défaut côté appelant.
     *
     * @return array<string, string>
     */
    public function enMap(): array
    {
        $map = [];

        foreach ($this->findAll() as $contenu) {
            $map[(string) $contenu['cle']] = (string) $contenu['valeur'];
        }

        return $map;
    }
}
