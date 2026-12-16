<?php

namespace App\Controllers;

use App\Models\EvenementModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Page publique d'un événement.
 */
class Evenement extends BaseController
{
    public function detail(int $idEvenement): string
    {
        $evenement = (new EvenementModel())->find($idEvenement);

        if ($evenement === null) {
            throw PageNotFoundException::forPageNotFound('Cet événement n’existe pas.');
        }

        return view('pages/evenement_detail', [
            'title'       => $evenement['titre'],
            'description' => $evenement['resume'],
            'evenement'   => $evenement,
        ]);
    }
}
