<?php

namespace App\Libraries;

use DateTimeImmutable;

/**
 * Découpe un mois en semaines (du lundi au dimanche) pour l'afficher en calendrier.
 */
class CalendrierMensuel
{
    public readonly DateTimeImmutable $premierJour;
    public readonly DateTimeImmutable $dernierJour;

    /**
     * @param mixed             $moisDemande mois au format AAAA-MM ; le mois en cours est utilisé s'il est invalide
     * @param DateTimeImmutable $aujourdhui  date du jour
     */
    public function __construct(mixed $moisDemande, DateTimeImmutable $aujourdhui)
    {
        $moisValide = is_string($moisDemande) && preg_match('/\A20\d{2}-(0[1-9]|1[0-2])\z/', $moisDemande) === 1;
        $mois       = $moisValide ? $moisDemande : $aujourdhui->format('Y-m');

        $this->premierJour = new DateTimeImmutable($mois . '-01');
        $this->dernierJour = $this->premierJour->modify('last day of this month');
    }

    public function moisPrecedent(): string
    {
        return $this->premierJour->modify('-1 month')->format('Y-m');
    }

    public function moisSuivant(): string
    {
        return $this->premierJour->modify('+1 month')->format('Y-m');
    }

    /**
     * Semaines du mois ; les cases hors du mois valent null.
     *
     * @return list<list<DateTimeImmutable|null>>
     */
    public function semaines(): array
    {
        $casesVidesAvant = (int) $this->premierJour->format('N') - 1;
        $cases           = array_fill(0, $casesVidesAvant, null);

        for ($jour = $this->premierJour; $jour <= $this->dernierJour; $jour = $jour->modify('+1 day')) {
            $cases[] = $jour;
        }

        return array_map(
            static fn (array $semaine): array => array_pad($semaine, 7, null),
            array_chunk($cases, 7),
        );
    }
}
