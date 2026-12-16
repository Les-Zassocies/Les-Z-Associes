<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UtilisateurModel;

/**
 * Authentification de l'espace d'administration (KAN-35).
 *
 * Gère l'affichage du formulaire de connexion (GET), son traitement (POST)
 * et la déconnexion. La protection des pages d'admin est assurée par le
 * filtre AuthFilter, pas par ce contrôleur.
 */
class Auth extends BaseController
{
    /**
     * Affiche le formulaire de connexion.
     *
     * @return string|\CodeIgniter\HTTP\RedirectResponse
     */
    public function connexion()
    {
        helper(['form', 'url']);

        // Déjà connecté : inutile de revoir le formulaire.
        if (session()->get('estConnecte')) {
            return redirect()->to(site_url('admin'));
        }

        return view('admin/auth/connexion');
    }

    /**
     * Traite la soumission du formulaire de connexion.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function traiterConnexion()
    {
        helper(['form', 'url']);

        $regles = [
            'identifiant'  => 'required',
            'mot_de_passe' => 'required',
        ];

        if (! $this->validate($regles)) {
            return redirect()->back()
                ->withInput()
                ->with('erreur', 'Veuillez renseigner votre identifiant et votre mot de passe.');
        }

        $identifiant = (string) $this->request->getPost('identifiant');
        $motDePasse  = (string) $this->request->getPost('mot_de_passe');

        $utilisateur = (new UtilisateurModel())->verifierIdentifiants($identifiant, $motDePasse);

        if ($utilisateur === null) {
            return redirect()->back()
                ->withInput()
                ->with('erreur', 'Identifiant ou mot de passe incorrect.');
        }

        // Ouverture de session.
        session()->set([
            'estConnecte'     => true,
            'id_admin'        => $utilisateur['id'],
            'identifiant'     => $utilisateur['identifiant'],
            'nom'             => $utilisateur['nom'] ?? $utilisateur['identifiant'],
        ]);

        return redirect()->to(site_url('admin'))
            ->with('succes', 'Connexion réussie. Bienvenue !');
    }

    /**
     * Déconnecte l'administrateur et vide la session.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function deconnexion()
    {
        helper('url');

        session()->destroy();

        return redirect()->to(site_url('admin/connexion'))
            ->with('succes', 'Vous avez été déconnecté.');
    }
}
