<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Actualités de l'association.
 */
class ActualiteModel extends Model
{
    protected $table         = 'actualites';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['titre', 'extrait', 'contenu', 'image', 'date_publication'];
    protected $useTimestamps = true;

    /**
     * Dernières actualités déjà publiées, de la plus récente à la plus ancienne.
     *
     * @return list<array<string, mixed>>
     */
    public function dernieres(int $limite = 3): array
    {
        return $this->where('date_publication <=', date('Y-m-d'))
            ->orderBy('date_publication', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll($limite);
    }

    /**
     * Actualités déjà publiées, réparties sur plusieurs pages, de la plus récente à la plus ancienne.
     *
     * @return list<array<string, mixed>>
     */
    public function paginerPubliees(int $parPage = 6): array
    {
        return $this->where('date_publication <=', date('Y-m-d'))
            ->orderBy('date_publication', 'DESC')
            ->orderBy('id', 'DESC')
            ->paginate($parPage);
    }
}
