<?php

namespace App\Controllers;

use App\Models\ActualiteModel;
use App\Models\ContenuModel;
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
            'missions'    => $this->lire(static fn (): array => model(MissionModel::class)->phares(8)),
            'actualites'  => $this->lire(static fn (): array => model(ActualiteModel::class)->dernieres()),
        ]);
    }

    public function association(): string
    {
        return view('pages/association', [
            'title'       => 'L’association',
            'description' => 'Découvrir l’association Les Z’Associés, au Havre.',
            'association' => config(Association::class),
            'textes'      => $this->lireTextes(),
            'membres'     => $this->lire(static fn (): array => model(MembreModel::class)->listerMembres()),
        ]);
    }

    /**
     * Textes éditables de la page (table « contenus »), par clé.
     *
     * La page reste affichable avec les textes par défaut du fichier de
     * configuration si la base est indisponible.
     *
     * @return array<string, string>
     */
    private function lireTextes(): array
    {
        try {
            return model(ContenuModel::class)->enMap();
        } catch (DatabaseException $e) {
            log_message('error', 'Lecture des contenus impossible : {message}', ['message' => $e->getMessage()]);

            return [];
        }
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
