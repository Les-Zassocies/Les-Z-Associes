<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;
use Config\Association;

/**
 * Formulaire de contact (KAN-32) et envoi par e-mail (KAN-33).
 *
 * Les messages sont transmis à l'association et ne sont ni stockés ni consultables
 * depuis l'administration (cahier des charges, §4.7 et §9).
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
        'message' => 'required|min_length[10]|max_length[2000]',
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
            'min_length' => 'Votre message est trop court.',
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
            'association' => config('Association'),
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

        if (! $this->transmettre($demande)) {
            return redirect()->to(site_url('contact'))
                ->withInput()
                ->with('erreurs', ['general' => 'L’envoi a échoué. Merci de réessayer plus tard ou de nous contacter directement.']);
        }

        return redirect()->to(site_url('contact'))
            ->with('succes', 'Votre message a bien été envoyé. L’association vous répondra dès que possible.');
    }

    /**
     * Envoie le message à l'association. La cause d'un échec est consignée dans les journaux.
     *
     * @param array<string, string> $demande saisie validée
     */
    private function transmettre(array $demande): bool
    {
        $destinataire = config(Association::class)->email;
        if ($destinataire === '') {
            $destinataire = (string) env('contact.destinataire', '');
        }

        if ($destinataire === '') {
            log_message('error', 'Contact : aucune adresse de destination configurée (Config\\Association::$email ou contact.destinataire).');

            return false;
        }

        $nomComplet = $demande['prenom'] . ' ' . $demande['nom'];

        $email = service('email');
        $email->setFrom($destinataire, 'Formulaire de contact – Les Z’Associés');
        $email->setReplyTo($demande['email'], $nomComplet);
        $email->setTo($destinataire);
        $email->setSubject('Contact : ' . self::OBJETS[$demande['objet']]);
        $email->setMessage(
            'Nom : ' . $nomComplet . "\n"
            . 'E-mail : ' . $demande['email'] . "\n\n"
            . "Message :\n" . $demande['message']
        );

        if (! $email->send()) {
            log_message('error', 'Contact : échec de l’envoi de l’e-mail. {debug}', ['debug' => $email->printDebugger(['headers'])]);

            return false;
        }

        return true;
    }
}
