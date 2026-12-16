<?php

namespace App\Controllers;

use App\Libraries\CalendrierMensuel;
use App\Models\EvenementModel;
use DateTimeImmutable;
use DateTimeZone;

/**
 * Page publique des actualités et événements.
 */
class Actualite extends BaseController
{
    /**
     * Affiche les événements à la une et le calendrier du mois. La liste des actualités sera ajoutée avec KAN-30.
     */
    public function index(): string
    {
        $aujourdhui     = new DateTimeImmutable('today', new DateTimeZone('Europe/Paris'));
        $calendrier     = new CalendrierMensuel($this->request->getGet('mois'), $aujourdhui);
        $evenementModel = new EvenementModel();

        return view('pages/actualites', [
            'title'          => 'Actualités et événements',
            'description'    => 'Les actualités et les événements de l’association Les Z’Associés, au Havre.',
            'evenements'     => $evenementModel->listerALaUne($aujourdhui->format('Y-m-d')),
            'calendrier'     => $calendrier,
            'evenementsMois' => $evenementModel->listerEntre(
                $calendrier->premierJour->format('Y-m-d'),
                $calendrier->dernierJour->format('Y-m-d'),
            ),
        ]);
    }
}
