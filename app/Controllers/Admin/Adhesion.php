<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ExportCsv;
use App\Models\AdhesionModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Consultation des demandes d'adhésion (KAN-53), protégée par le filtre « auth ».
 */
class Adhesion extends BaseController
{
    public function index(): string
    {
        return view('admin/adhesions/index', [
            'titre'     => 'Adhésions',
            'adhesions' => (new AdhesionModel())->recentes(),
        ]);
    }

    public function exporter(): ResponseInterface
    {
        $lignes = array_map(
            static fn (array $a): array => [$a['created_at'], $a['prenom'], $a['nom'], $a['email'], $a['telephone'], $a['message']],
            (new AdhesionModel())->recentes(),
        );

        $csv = (new ExportCsv())->generer(['Date', 'Prénom', 'Nom', 'E-mail', 'Téléphone', 'Message'], $lignes);

        return $this->response->download('adhesions.csv', $csv);
    }
}
