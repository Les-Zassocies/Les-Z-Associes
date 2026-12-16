<?php

namespace App\Controllers;

use App\Models\AbonneModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Inscription et désinscription à la newsletter (KAN-56).
 */
class Newsletter extends BaseController
{
    protected $helpers = ['url', 'form'];

    public function index(): string
    {
        return view('pages/newsletter', [
            'title'       => 'Newsletter',
            'description' => 'Recevoir les nouvelles de l’association Les Z’Associés.',
        ]);
    }

    public function inscrire(): RedirectResponse
    {
        $modele = new AbonneModel();
        $email  = $this->emailSaisi();

        $erreurs = [];
        if ($this->request->getPost('consentement') !== '1') {
            $erreurs['consentement'] = 'Votre accord est nécessaire pour vous inscrire.';
        }

        if (! $modele->validate(['email' => $email])) {
            $erreurs += $modele->errors();
        }

        if ($erreurs !== []) {
            return redirect()->to(site_url('newsletter'))->withInput()->with('erreurs', $erreurs);
        }

        $modele->inscrire($email);

        // Même message pour une adresse déjà inscrite : la liste ne doit pas être devinable
        return redirect()->to(site_url('newsletter'))->with('succes', 'Votre inscription est enregistrée.');
    }

    public function pageDesinscription(): string
    {
        return view('pages/newsletter_desinscription', [
            'title'       => 'Se désinscrire de la newsletter',
            'description' => 'Ne plus recevoir la newsletter des Z’Associés.',
        ]);
    }

    public function desinscrire(): RedirectResponse
    {
        $modele = new AbonneModel();
        $email  = $this->emailSaisi();

        if (! $modele->validate(['email' => $email])) {
            return redirect()->to(site_url('newsletter/desinscription'))->withInput()->with('erreurs', $modele->errors());
        }

        $modele->desinscrire($email);

        return redirect()->to(site_url('newsletter/desinscription'))
            ->with('succes', 'Cette adresse ne figure plus sur la liste.');
    }

    private function emailSaisi(): string
    {
        $email = $this->request->getPost('email');

        return is_string($email) ? mb_strtolower(trim($email)) : '';
    }
}
