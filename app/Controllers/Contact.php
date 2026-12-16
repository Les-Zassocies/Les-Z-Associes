<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;
use Config\Association;
use Config\Services;

/**
 * Formulaire de contact (KAN-33).
 *
 * Les messages sont transmis par e-mail à l'association et ne sont ni stockés
 * ni consultables depuis l'administration (CDC §4.7, §9).
 */
class Contact extends BaseController
{
    /** @var list<string> */
    protected $helpers = ['url', 'form'];

    /**
     * Affiche le formulaire de contact.
     */
    public function index(): string
    {
        return view('pages/contact', [
            'title'       => 'Contact',
            'description' => 'Contacter l’association Les Z’Associés, au Havre.',
        ]);
    }

    /**
     * Valide la saisie puis transmet le message par e-mail à l'association.
     */
    public function envoyer(): RedirectResponse
    {
        $donnees = [];
        foreach (['nom', 'email', 'sujet', 'message'] as $champ) {
            $valeur          = $this->request->getPost($champ);
            $donnees[$champ] = is_string($valeur) ? trim($valeur) : '';
        }

        $regles = [
            'nom'     => 'required|min_length[2]|max_length[100]',
            'email'   => 'required|valid_email|max_length[254]',
            'sujet'   => 'permit_empty|max_length[150]',
            'message' => 'required|min_length[10]|max_length[2000]',
        ];
        $messages = [
            'nom'     => [
                'required'   => 'Merci d’indiquer votre nom.',
                'min_length' => 'Le nom est trop court.',
            ],
            'email'   => [
                'required'    => 'Merci d’indiquer votre adresse e-mail.',
                'valid_email' => 'Cette adresse e-mail n’est pas valide.',
            ],
            'message' => [
                'required'   => 'Merci d’écrire votre message.',
                'min_length' => 'Votre message est trop court.',
            ],
        ];

        $validation = Services::validation();
        if (! $validation->setRules($regles, $messages)->run($donnees)) {
            return redirect()->to(site_url('contact'))
                ->withInput()
                ->with('erreurs', $validation->getErrors());
        }

        $association  = config(Association::class);
        $destinataire = $association instanceof Association ? $association->email : '';
        if ($destinataire === '') {
            $destinataire = (string) env('contact.destinataire', '');
        }

        if ($destinataire === '') {
            log_message('error', 'Contact : aucune adresse de destination configurée (Config\\Association::$email ou contact.destinataire).');

            return redirect()->to(site_url('contact'))
                ->withInput()
                ->with('erreurs', ['general' => 'Le formulaire de contact est momentanément indisponible. Merci de réessayer plus tard.']);
        }

        $email = Services::email();
        $email->setFrom($destinataire, 'Formulaire de contact – Les Z’Associés');
        $email->setReplyTo($donnees['email'], $donnees['nom']);
        $email->setTo($destinataire);
        $email->setSubject($donnees['sujet'] !== '' ? $donnees['sujet'] : 'Nouveau message depuis le site');
        $email->setMessage(
            'Nom : ' . $donnees['nom'] . "\n"
            . 'E-mail : ' . $donnees['email'] . "\n\n"
            . "Message :\n" . $donnees['message']
        );

        if (! $email->send()) {
            log_message('error', 'Contact : échec de l’envoi de l’e-mail. {debug}', ['debug' => $email->printDebugger(['headers'])]);

            return redirect()->to(site_url('contact'))
                ->withInput()
                ->with('erreurs', ['general' => 'L’envoi a échoué. Merci de réessayer plus tard ou de nous contacter directement.']);
        }

        return redirect()->to(site_url('contact'))
            ->with('succes', 'Votre message a bien été envoyé. L’association vous répondra dès que possible.');
    }
}
