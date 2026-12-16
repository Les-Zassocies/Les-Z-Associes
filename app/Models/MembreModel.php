<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Membres présentés sur la page de l'association.
 */
class MembreModel extends Model
{
    protected $table         = 'membres';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['prenom', 'nom', 'role', 'photo', 'ordre'];
    protected $useTimestamps = true;

    /**
     * Retourne les membres dans l'ordre d'affichage choisi par l'association.
     *
     * @return list<array<string, mixed>>
     */
    public function listerMembres(): array
    {
        return $this->orderBy('ordre')->orderBy('id')->findAll();
    }
}
