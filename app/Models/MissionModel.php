<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Missions (actions) de l'association.
 */
class MissionModel extends Model
{
    protected $table         = 'missions';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['titre', 'resume', 'image', 'mise_en_avant'];
    protected $useTimestamps = true;

    /**
     * Missions mises en avant sur la page d'accueil.
     *
     * @return list<array<string, mixed>>
     */
    public function phares(int $limite = 3): array
    {
        return $this->where('mise_en_avant', true)->orderBy('id')->findAll($limite);
    }
}
