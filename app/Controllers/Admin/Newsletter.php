<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ExportCsv;
use App\Models\AbonneModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Consultation des inscrits à la newsletter (KAN-56), protégée par le filtre « auth ».
 */
class Newsletter extends BaseController
{
    public function index(): string
    {
        return view('admin/newsletter/index', [
            'titre'   => 'Newsletter',
            'abonnes' => (new AbonneModel())->recents(),
        ]);
    }

    public function exporter(): ResponseInterface
    {
        $lignes = array_map(
            static fn (array $a): array => [$a['created_at'], $a['email']],
            (new AbonneModel())->recents(),
        );

        $csv = (new ExportCsv())->generer(['Date', 'E-mail'], $lignes);

        return $this->response->download('newsletter.csv', $csv);
    }
}
