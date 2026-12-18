<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Réglages du site modifiables depuis l'administration (KAN-61).
 *
 * Table clé / valeur : une clé absente signifie « valeur par défaut de Config\Association ».
 */
class ReglageModel extends Model
{
    protected $table         = 'reglages';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['cle', 'valeur'];
    protected $useTimestamps = true;

    /**
     * Retourne les réglages sous forme de table clé => valeur.
     *
     * @return array<string, string>
     */
    public function enMap(): array
    {
        $map = [];

        foreach ($this->findAll() as $reglage) {
            $map[(string) $reglage['cle']] = (string) $reglage['valeur'];
        }

        return $map;
    }

    /**
     * Enregistre plusieurs réglages (création ou mise à jour de chaque clé).
     *
     * @param array<string, string> $valeurs clé => valeur
     */
    public function enregistrer(array $valeurs): void
    {
        $this->db->transStart();

        foreach ($valeurs as $cle => $valeur) {
            $existant = $this->where('cle', $cle)->first();

            if ($existant === null) {
                $this->insert(['cle' => $cle, 'valeur' => $valeur]);
            } else {
                $this->update($existant['id'], ['valeur' => $valeur]);
            }
        }

        $this->db->transComplete();
    }
}
