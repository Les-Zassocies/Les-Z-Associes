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

    // Validation appliquée automatiquement aux insert()/update() (KAN-36).
    protected $validationRules = [
        'titre'            => 'required|max_length[150]',
        'extrait'          => 'required|max_length[255]',
        'contenu'          => 'permit_empty|string',
        'date_publication' => 'required|valid_date[Y-m-d]',
    ];

    protected $validationMessages = [
        'titre' => [
            'required'   => 'Le titre est obligatoire.',
            'max_length' => 'Le titre ne doit pas dépasser 150 caractères.',
        ],
        'extrait' => [
            'required'   => "L'extrait est obligatoire.",
            'max_length' => "L'extrait ne doit pas dépasser 255 caractères.",
        ],
        'date_publication' => [
            'required'   => 'La date de publication est obligatoire.',
            'valid_date' => 'La date de publication doit être une date valide (AAAA-MM-JJ).',
        ],
    ];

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
