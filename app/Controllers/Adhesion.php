<?php

namespace App\Controllers;

use App\Models\AdhesionModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Demande d'adhésion en ligne (KAN-53). Aucun paiement.
 */
class Adhesion extends BaseController
{
    protected $helpers = ['url', 'form'];

    public function index(): string
    {
        return view('pages/adhesion', [
            'title'       => 'Adhérer',
            'description' => 'Demander à adhérer à l’association Les Z’Associés.',
        ]);
    }

    public function envoyer(): RedirectResponse
    {
        $modele  = new AdhesionModel();
        $demande = [];

        foreach (['prenom', 'nom', 'email', 'telephone', 'message'] as $champ) {
            $valeur          = $this->request->getPost($champ);
            $demande[$champ] = is_string($valeur) ? trim($valeur) : '';
        }

        $erreurs = [];
        if ($this->request->getPost('consentement') !== '1') {
            $erreurs['consentement'] = 'Votre accord est nécessaire pour traiter la demande.';
        }

        // validate() d'abord : les erreurs des champs sont signalées même sans l'accord
        if (! $modele->validate($demande)) {
            $erreurs += $modele->errors();
        }

        if ($erreurs !== []) {
            return redirect()->to(site_url('adherer'))->withInput()->with('erreurs', $erreurs);
        }

        $modele->insert($demande);

        return redirect()->to(site_url('adherer'))
            ->with('succes', 'Votre demande d’adhésion a bien été enregistrée. L’association vous recontactera.');
    }
}
