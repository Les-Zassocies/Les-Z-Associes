<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

/**
 * Formulaire de contact (KAN-32). Les messages ne sont pas enregistrés en base (cahier des charges, §9).
 */
class Contact extends BaseController
{
    /**
     * Objets proposés : code envoyé par le formulaire => libellé affiché.
     */
    private const OBJETS = [
        'information' => 'Information',
        'benevolat'   => 'Devenir bénévole',
        'partenariat' => 'Devenir partenaire',
        'autre'       => 'Autre demande',
    ];

    /**
     * Champs à confirmer avec l'association.
     */
    private const REGLES = [
        'prenom'  => 'required|max_length[100]',
        'nom'     => 'required|max_length[100]',
        'email'   => 'required|valid_email|max_length[254]',
        'objet'   => 'required|in_list[information,benevolat,partenariat,autre]',
        'message' => 'required|max_length[2000]',
    ];

    private const MESSAGES_ERREUR = [
        'prenom' => ['required' => 'Indiquez votre prénom.', 'max_length' => 'Le prénom est trop long.'],
        'nom'    => ['required' => 'Indiquez votre nom.', 'max_length' => 'Le nom est trop long.'],
        'email'  => [
            'required'    => 'Indiquez votre adresse e-mail.',
            'valid_email' => 'L’adresse e-mail n’est pas valide.',
            'max_length'  => 'L’adresse e-mail est trop longue.',
        ],
        'objet'   => ['required' => 'Choisissez un objet.', 'in_list' => 'Choisissez un objet de la liste.'],
        'message' => [
            'required'   => 'Écrivez votre message.',
            'max_length' => 'Le message ne doit pas dépasser 2000 caractères.',
        ],
    ];

    protected $helpers = ['url', 'form'];

    public function index(): string
    {
        return view('pages/contact', [
            'title'       => 'Contact',
            'description' => 'Contacter l’association Les Z’Associés, au Havre.',
            'objets'      => self::OBJETS,
        ]);
    }

    public function envoyer(): RedirectResponse
    {
        $demande = [];

        foreach (array_keys(self::REGLES) as $champ) {
            $valeur          = $this->request->getPost($champ);
            $demande[$champ] = is_string($valeur) ? trim($valeur) : '';
        }

        if (! $this->validateData($demande, self::REGLES, self::MESSAGES_ERREUR)) {
            // Réaffiche la saisie nettoyée : un champ envoyé en tableau ferait échouer la vue
            $this->request->setGlobal('post', $demande);

            return redirect()->to(site_url('contact'))->withInput()->with('erreurs', $this->validator->getErrors());
        }

        // TODO (KAN-33) : envoyer $demande par e-mail, puis confirmer « Votre message a bien été envoyé. »
        return redirect()->to(site_url('contact'))
            ->with('succes', 'Votre message est complet, mais l’envoi à l’association n’est pas encore activé.');
    }
}
