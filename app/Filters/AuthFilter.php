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
     * Les paramètres de la signature sont imposés par FilterInterface,
     * même s'ils ne sont pas tous utilisés ici.
     *
     * @param array|null $arguments
     *
     * @return RequestInterface|ResponseInterface|void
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
     * Signature imposée par FilterInterface (paramètres non utilisés ici).
     *
     * @param array|null $arguments
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
