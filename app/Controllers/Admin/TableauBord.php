<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

/**
 * Tableau de bord de l'espace d'administration (KAN-35).
 *
 * Page d'accueil de l'admin après connexion. Les rubriques de gestion
 * (actualités, photos, textes…) y seront ajoutées par les stories suivantes.
 */
class TableauBord extends BaseController
{
    /**
     * Affiche le tableau de bord.
     *
     * @return string
     */
    public function index(): string
    {
        helper('url');

        return view('admin/tableau_bord');
    }
}
