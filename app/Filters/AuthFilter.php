<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Filtre d'authentification de l'espace d'administration (KAN-35).
 *
 * Appliqué aux routes « admin/* » protégées : redirige vers la page de
 * connexion tout visiteur non authentifié, au lieu de répéter le contrôle
 * d'accès dans chaque contrôleur.
 */
class AuthFilter implements FilterInterface
{
    /**
     * Bloque l'accès si l'administrateur n'est pas connecté.
     *
     * @param array|null $arguments
     *
     * @return RequestInterface|ResponseInterface|void
     *
     * Signature imposée par FilterInterface ; les paramètres non utilisés
     * ici sont obligatoires.
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('estConnecte')) {
            session()->setFlashdata('erreur', 'Veuillez vous connecter pour accéder à l\'administration.');

            return redirect()->to(site_url('admin/connexion'));
        }
    }

    /**
     * Aucun traitement après la requête.
     *
     * @param array|null $arguments
     *
     * @return void
     *
     * Signature imposée par FilterInterface ; les paramètres non utilisés
     * ici sont obligatoires.
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
