<?php

namespace App\Controllers;

use App\Models\ActualiteModel;
use App\Models\MembreModel;
use App\Models\MissionModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use Config\Association;

class Home extends BaseController
{
    public function index(): string
    {
        return view('pages/accueil', [
            'title'       => 'Accueil',
            'description' => 'Les Z’Associés, association humanitaire au Havre.',
            'missions'    => $this->lire(static fn (): array => model(MissionModel::class)->phares()),
            'actualites'  => $this->lire(static fn (): array => model(ActualiteModel::class)->dernieres()),
        ]);
    }

    public function association(): string
    {
        return view('pages/association', [
            'title'       => 'L’association',
            'description' => 'Découvrir l’association Les Z’Associés, au Havre.',
            'association' => config(Association::class),
            'membres'     => $this->lire(static fn (): array => model(MembreModel::class)->listerMembres()),
        ]);
    }

    /**
     * Lit une liste en base ; la page reste affichable (liste vide) si la base est indisponible.
     *
     * @param callable(): list<array<string, mixed>> $requete
     *
     * @return list<array<string, mixed>>
     */
    private function lire(callable $requete): array
    {
        try {
            return $requete();
        } catch (DatabaseException $e) {
            log_message('error', 'Lecture en base impossible : {message}', ['message' => $e->getMessage()]);

            return [];
        }
    }
}
