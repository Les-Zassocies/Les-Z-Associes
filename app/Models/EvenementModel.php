<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Événements de l'association, passés et à venir.
 */
class EvenementModel extends Model
{
    protected $table         = 'evenements';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['titre', 'resume', 'date_evenement', 'image', 'compte_rendu'];
    protected $useTimestamps = true;

    // Validation appliquée automatiquement aux insert()/update() (KAN-38).
    protected $validationRules = [
        'titre'          => 'required|max_length[150]',
        'resume'         => 'required|max_length[255]',
        'date_evenement' => 'required|valid_date[Y-m-d]',
        'compte_rendu'   => 'permit_empty|max_length[5000]',
    ];

    protected $validationMessages = [
        'titre' => [
            'required'   => 'Le titre est obligatoire.',
            'max_length' => 'Le titre ne doit pas dépasser 150 caractères.',
        ],
        'resume' => [
            'required'   => 'Le résumé est obligatoire.',
            'max_length' => 'Le résumé ne doit pas dépasser 255 caractères.',
        ],
        'date_evenement' => [
            'required'   => "La date de l'événement est obligatoire.",
            'valid_date' => "La date de l'événement doit être une date valide (AAAA-MM-JJ).",
        ],
        'compte_rendu' => [
            'max_length' => 'Le compte rendu ne doit pas dépasser 5000 caractères.',
        ],
    ];

    /**
     * Retourne les prochains événements, précédés du dernier passé et complétés par
     * d'autres événements passés s'il reste de la place.
     *
     * @param string $aujourdhui date au format AAAA-MM-JJ
     *
     * @return list<array<string, mixed>> événements classés par date
     */
    public function listerALaUne(string $aujourdhui, int $limite = 3): array
    {
        $aVenir = $this->where('date_evenement >=', $aujourdhui)
            ->orderBy('date_evenement')
            ->orderBy('id')
            ->findAll($limite);

        $passes = $this->where('date_evenement <', $aujourdhui)
            ->orderBy('date_evenement', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll(max(1, $limite - count($aVenir)));

        // Une place est gardée pour l'événement qui vient de passer
        return [...array_reverse($passes), ...array_slice($aVenir, 0, $limite - count($passes))];
    }

    /**
     * Retourne les événements à venir, du plus proche au plus lointain. Le jour même compte.
     *
     * @return list<array<string, mixed>>
     */
    public function listerAVenir(string $aujourdhui): array
    {
        return $this->where('date_evenement >=', $aujourdhui)
            ->orderBy('date_evenement')
            ->orderBy('id')
            ->findAll();
    }

    /**
     * Retourne une page d'événements passés, du plus récent au plus ancien.
     *
     * @return list<array<string, mixed>>
     */
    public function paginerPasses(string $aujourdhui, int $parPage = 6): array
    {
        return $this->where('date_evenement <', $aujourdhui)
            ->orderBy('date_evenement', 'DESC')
            ->orderBy('id', 'DESC')
            ->paginate($parPage);
    }

    /**
     * Retourne les événements entre deux dates incluses, classés par date.
     *
     * @return list<array<string, mixed>>
     */
    public function listerEntre(string $premierJour, string $dernierJour): array
    {
        return $this->where('date_evenement >=', $premierJour)
            ->where('date_evenement <=', $dernierJour)
            ->orderBy('date_evenement')
            ->orderBy('id')
            ->findAll();
    }
}
