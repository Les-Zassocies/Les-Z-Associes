<?php

namespace App\Controllers;

use App\Models\MissionModel;
use App\Models\PhotoModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Pages publiques des actions et missions.
 */
class Mission extends BaseController
{
    /**
     * Affiche les missions en cartes, avec un filtre facultatif par catégorie.
     */
    public function index(): string
    {
        $categorieChoisie = $this->request->getGet('categorie');

        // Une catégorie inconnue affiche toutes les missions
        if (! is_string($categorieChoisie) || ! isset(MissionModel::CATEGORIES[$categorieChoisie])) {
            $categorieChoisie = null;
        }

        return view('pages/missions', [
            'title'            => 'Nos actions et missions',
            'description'      => 'Découvrir les missions de l’association Les Z’Associés, au Havre.',
            'missions'         => (new MissionModel())->listerMissions($categorieChoisie),
            'categories'       => MissionModel::CATEGORIES,
            'categorieChoisie' => $categorieChoisie,
        ]);
    }

    /**
     * Affiche une mission. Le contenu détaillé sera ajouté avec KAN-27.
     */
    public function detail(int $idMission): string
    {
        $mission = (new MissionModel())->find($idMission);

        if ($mission === null) {
            throw PageNotFoundException::forPageNotFound('Cette mission n’existe pas.');
        }

        return view('pages/mission_detail', [
            'title'       => $mission['titre'],
            'description' => $mission['resume'],
            'mission'     => $mission,
            'categories'  => MissionModel::CATEGORIES,
            'photos'      => (new PhotoModel())->pourMission($idMission),
        ]);
    }
}
