<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Photos des missions (mini-galerie, KAN-37).
 */
class PhotoModel extends Model
{
    protected $table         = 'photos';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['mission_id', 'chemin', 'nom_original', 'description'];
    protected $useTimestamps = true;

    /**
     * Photos d'une mission, de la plus récente à la plus ancienne.
     *
     * @param int $missionId Identifiant de la mission.
     *
     * @return list<array<string, mixed>>
     */
    public function pourMission(int $missionId): array
    {
        return $this->where('mission_id', $missionId)
            ->orderBy('id', 'DESC')
            ->findAll();
    }
}
