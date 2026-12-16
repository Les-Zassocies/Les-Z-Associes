<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Missions menées par l'association.
 */
class MissionModel extends Model
{
    /**
     * Catégories possibles : nom court pour les filtres, nom complet pour les cartes.
     */
    public const CATEGORIES = [
        'collectes'    => ['nomCourt' => 'Collectes', 'nomComplet' => 'Collectes solidaires'],
        'entraide'     => ['nomCourt' => 'Entraide', 'nomComplet' => 'Entraide & proximité'],
        'mobilisation' => ['nomCourt' => 'Mobilisation', 'nomComplet' => 'Mobilisation collective'],
    ];

    protected $table         = 'missions';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['titre', 'categorie', 'resume', 'image'];
    protected $useTimestamps = true;

    /**
     * Retourne les missions, de la plus récente à la plus ancienne.
     *
     * @param string|null $categorie limite la liste à une catégorie
     *
     * @return list<array<string, mixed>>
     */
    public function listerMissions(?string $categorie = null): array
    {
        if ($categorie !== null) {
            $this->where('categorie', $categorie);
        }

        return $this->orderBy('created_at', 'DESC')->orderBy('id', 'DESC')->findAll();
    }
}
