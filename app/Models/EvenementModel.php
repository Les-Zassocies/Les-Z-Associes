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
    protected $allowedFields = ['titre', 'resume', 'date_evenement'];
    protected $useTimestamps = true;

    /**
     * Retourne les prochains événements, complétés par les plus récents s'il en manque.
     *
     * @param string $aujourdhui date au format AAAA-MM-JJ
     *
     * @return list<array<string, mixed>> événements classés par date
     */
    public function listerALaUne(string $aujourdhui, int $limite = 3): array
    {
        $evenements = $this->where('date_evenement >=', $aujourdhui)
            ->orderBy('date_evenement')
            ->orderBy('id')
            ->findAll($limite);

        $placesRestantes = $limite - count($evenements);

        if ($placesRestantes > 0) {
            $evenementsPasses = $this->where('date_evenement <', $aujourdhui)
                ->orderBy('date_evenement', 'DESC')
                ->orderBy('id', 'DESC')
                ->findAll($placesRestantes);

            $evenements = [...array_reverse($evenementsPasses), ...$evenements];
        }

        return $evenements;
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
