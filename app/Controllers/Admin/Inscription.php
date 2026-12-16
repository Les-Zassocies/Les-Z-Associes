<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ExportCsv;
use App\Models\EvenementModel;
use App\Models\InscriptionModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Consultation des inscriptions à un événement (KAN-55), protégée par le filtre « auth ».
 */
class Inscription extends BaseController
{
    public function index(int $idEvenement): string
    {
        $evenement = $this->trouverOuEchouer($idEvenement);

        return view('admin/inscriptions/index', [
            'titre'        => 'Inscriptions',
            'evenement'    => $evenement,
            'inscriptions' => (new InscriptionModel())->listerPour($idEvenement),
        ]);
    }

    public function exporter(int $idEvenement): ResponseInterface
    {
        $this->trouverOuEchouer($idEvenement);

        $lignes = array_map(
            static fn (array $i): array => [$i['created_at'], $i['prenom'], $i['nom'], $i['email']],
            (new InscriptionModel())->listerPour($idEvenement),
        );

        $csv = (new ExportCsv())->generer(['Date', 'Prénom', 'Nom', 'E-mail'], $lignes);

        return $this->response->download('inscriptions-evenement-' . $idEvenement . '.csv', $csv);
    }

    /**
     * @return array<string, mixed>
     */
    private function trouverOuEchouer(int $idEvenement): array
    {
        $evenement = (new EvenementModel())->find($idEvenement);

        if ($evenement === null) {
            throw PageNotFoundException::forPageNotFound('Événement introuvable.');
        }

        return (array) $evenement;
    }
}
