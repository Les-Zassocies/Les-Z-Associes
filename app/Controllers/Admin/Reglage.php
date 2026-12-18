<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ReglageModel;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Association;

/**
 * Modification des coordonnées et des réseaux sociaux depuis l'administration (KAN-61).
 *
 * Les valeurs sont enregistrées dans la table « reglages » et remplacent les valeurs
 * par défaut de Config\Association sur tout le site (footer, contact, pages légales).
 */
class Reglage extends BaseController
{
    /**
     * Règles de validation : champs facultatifs, liens en http(s) uniquement.
     */
    private const REGLES = [
        'email'     => 'permit_empty|valid_email|max_length[254]',
        'telephone' => 'permit_empty|max_length[30]|regex_match[/^[0-9 +().\-]+$/]',
        'adresse'   => 'permit_empty|max_length[255]',
    ];

    private const REGLE_LIEN = 'permit_empty|max_length[255]|valid_url_strict[http,https]';

    /** Cagnotte en ligne vers laquelle renvoie la page de don (KAN-48). */
    private const REGLE_CAGNOTTE = ['lienCagnotte' => self::REGLE_LIEN];

    private const MESSAGES = [
        'email'     => ['valid_email' => 'L’adresse e-mail n’est pas valide.', 'max_length' => 'L’adresse e-mail est trop longue.'],
        'telephone' => ['regex_match' => 'Le numéro ne doit contenir que des chiffres, espaces, +, ( ), . ou -.', 'max_length' => 'Le numéro est trop long.'],
        'adresse'   => ['max_length' => 'L’adresse est trop longue (255 caractères maximum).'],
        'lienCagnotte' => [
            'valid_url_strict' => 'Le lien de la cagnotte doit être une adresse complète commençant par https://.',
            'max_length'       => 'Le lien de la cagnotte est trop long.',
        ],
    ];

    /**
     * Formulaire pré-rempli avec les valeurs actuellement affichées sur le site.
     */
    public function index(): string
    {
        helper(['form', 'url']);

        return view('admin/reglages/form', [
            'titre'       => 'Coordonnées et réseaux sociaux',
            'association' => config(Association::class),
            'action'      => site_url('admin/coordonnees'),
        ]);
    }

    /**
     * Valide et enregistre les coordonnées.
     */
    public function enregistrer(): RedirectResponse
    {
        $association = config(Association::class);
        $reseaux     = array_keys($association->reseaux);

        $regles   = self::REGLES + self::REGLE_CAGNOTTE;
        $messages = self::MESSAGES;
        $valeurs  = [];

        foreach (['email', 'telephone', 'adresse', 'lienCagnotte'] as $champ) {
            $valeurs[$champ] = $this->lire($champ);
        }

        foreach ($reseaux as $i => $nom) {
            $champ            = 'reseau_' . $i;
            $regles[$champ]   = self::REGLE_LIEN;
            $messages[$champ] = ['valid_url_strict' => 'Le lien ' . $nom . ' doit être une adresse complète commençant par https://.', 'max_length' => 'Le lien ' . $nom . ' est trop long.'];
            $valeurs[$champ]  = $this->lire($champ);
        }

        if (! $this->validateData($valeurs, $regles, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $aEnregistrer = [
            'email'     => $valeurs['email'],
            'telephone' => $valeurs['telephone'],
            'adresse'   => $valeurs['adresse'],
            'lienCagnotte' => $valeurs['lienCagnotte'],
        ];

        foreach ($reseaux as $i => $nom) {
            $aEnregistrer['reseaux.' . $nom] = $valeurs['reseau_' . $i];
        }

        model(ReglageModel::class)->enregistrer($aEnregistrer);

        return redirect()->to(site_url('admin/coordonnees'))->with('succes', 'Coordonnées mises à jour.');
    }

    /**
     * Lit un champ POST sous forme de texte nettoyé (un tableau envoyé est ignoré).
     */
    private function lire(string $champ): string
    {
        $valeur = $this->request->getPost($champ);

        return is_string($valeur) ? trim($valeur) : '';
    }
}
