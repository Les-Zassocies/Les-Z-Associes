<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Missions (actions) menées par l'association.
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
    protected $allowedFields = [
        'titre', 'categorie', 'resume', 'image', 'mise_en_avant',
        'description', 'objectifs', 'lieux', 'resultats', 'date_debut', 'date_fin',
    ];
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
