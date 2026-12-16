<?php

namespace App\Controllers;

/**
 * Pages légales (RGPD) : mentions légales et politique de confidentialité (KAN-45).
 */
class Legal extends BaseController
{
    /**
     * Affiche les mentions légales.
     *
     * @return string
     */
    public function mentions(): string
    {
        return view('pages/mentions_legales', [
            'title'       => 'Mentions légales',
            'description' => 'Mentions légales du site de l’association Les Z’Associés, au Havre.',
        ]);
    }

    /**
     * Affiche la politique de confidentialité.
     *
     * @return string
     */
    public function confidentialite(): string
    {
        return view('pages/confidentialite', [
            'title'       => 'Politique de confidentialité',
            'description' => 'Usage des données personnelles collectées par Les Z’Associés.',
        ]);
    }

    /**
     * Affiche la page de gestion des cookies et du consentement (KAN-46).
     *
     * @return string
     */
    public function cookies(): string
    {
        return view('pages/cookies', [
            'title'       => 'Gérer les cookies',
            'description' => 'Consulter et modifier votre consentement aux cookies sur le site de Les Z’Associés.',
        ]);
    }
}
