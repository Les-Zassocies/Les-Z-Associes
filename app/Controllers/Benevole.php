<?php

namespace App\Controllers;

use App\Models\CandidatureBenevoleModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Candidature pour devenir bénévole (KAN-21, KAN-47).
 *
 * Enregistre une candidature ainsi que le consentement explicite à la
 * diffusion des photographies (RGPD). Aucun paiement n'est demandé.
 */
class Benevole extends BaseController
{
    protected $helpers = ['url', 'form'];

    public function index(): string
    {
        return view('pages/benevole', [
            'title'       => 'Devenir bénévole',
            'description' => 'Proposer sa candidature pour devenir bénévole de l’association Les Z’Associés.',
        ]);
    }

    public function envoyer(): RedirectResponse
    {
        $modele  = new CandidatureBenevoleModel();
        $demande = [];

        foreach (['prenom', 'nom', 'email', 'telephone', 'message'] as $champ) {
            $valeur          = $this->request->getPost($champ);
            $demande[$champ] = is_string($valeur) ? trim($valeur) : '';
        }

        // Consentement à la diffusion des photos : facultatif, enregistré tel quel (KAN-47).
        $demande['consentement_photos'] = $this->request->getPost('consentement_photos') === '1' ? 1 : 0;

        $erreurs = [];
        // Accord RGPD au traitement de la candidature : obligatoire pour soumettre.
        if ($this->request->getPost('consentement') !== '1') {
            $erreurs['consentement'] = 'Votre accord est nécessaire pour traiter la candidature.';
        }

        // validate() d'abord : les erreurs des champs sont signalées même sans l'accord
        if (! $modele->validate($demande)) {
            $erreurs += $modele->errors();
        }

        if ($erreurs !== []) {
            return redirect()->to(site_url('benevole'))->withInput()->with('erreurs', $erreurs);
        }

        $modele->insert($demande);

        return redirect()->to(site_url('benevole'))
            ->with('succes', 'Votre candidature a bien été enregistrée. L’association vous recontactera.');
    }
}
