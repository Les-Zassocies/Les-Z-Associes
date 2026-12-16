<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActualiteModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Gestion des actualités dans l'espace d'administration (KAN-36).
 *
 * CRUD complet : liste, création, modification et suppression. Les
 * opérations de modification se font en POST ; la validation est portée
 * par ActualiteModel. Les données écrites ici alimentent la même table
 * « actualites » que les pages publiques (accueil, rubrique Actualités).
 */
class Actualite extends BaseController
{
    /**
     * Liste paginée des actualités.
     *
     * @return string
     */
    public function index(): string
    {
        helper('url');

        $modele = new ActualiteModel();

        return view('admin/actualites/index', [
            'titre'      => 'Actualités',
            'actualites' => $modele->orderBy('date_publication', 'DESC')
                ->orderBy('id', 'DESC')
                ->paginate(10),
            'pager'      => $modele->pager,
        ]);
    }

    /**
     * Formulaire de création.
     *
     * @return string
     */
    public function ajouter(): string
    {
        helper(['form', 'url']);

        return view('admin/actualites/form', [
            'titre'      => 'Nouvelle actualité',
            'mode'       => 'ajout',
            'actualite'  => null,
            'action'     => site_url('admin/actualites/ajouter'),
        ]);
    }

    /**
     * Enregistre une nouvelle actualité.
     *
     * @return RedirectResponse
     */
    public function creer(): RedirectResponse
    {
        $modele = new ActualiteModel();

        if (! $modele->insert($this->donneesSaisies())) {
            return redirect()->back()->withInput()
                ->with('errors', $modele->errors());
        }

        return redirect()->to(site_url('admin/actualites'))
            ->with('succes', 'Actualité créée.');
    }

    /**
     * Formulaire de modification.
     *
     * @param int $id Identifiant de l'actualité.
     *
     * @return string
     */
    public function modifier(int $id): string
    {
        helper(['form', 'url']);

        return view('admin/actualites/form', [
            'titre'     => 'Modifier l\'actualité',
            'mode'      => 'modification',
            'actualite' => $this->trouverOuEchouer($id),
            'action'    => site_url('admin/actualites/' . $id . '/modifier'),
        ]);
    }

    /**
     * Met à jour une actualité existante.
     *
     * @param int $id Identifiant de l'actualité.
     *
     * @return RedirectResponse
     */
    public function mettreAJour(int $id): RedirectResponse
    {
        $modele = new ActualiteModel();
        $this->trouverOuEchouer($id);

        if (! $modele->update($id, $this->donneesSaisies())) {
            return redirect()->back()->withInput()
                ->with('errors', $modele->errors());
        }

        return redirect()->to(site_url('admin/actualites'))
            ->with('succes', 'Actualité mise à jour.');
    }

    /**
     * Page de confirmation avant suppression.
     *
     * @param int $id Identifiant de l'actualité.
     *
     * @return string
     */
    public function confirmerSuppression(int $id): string
    {
        helper(['form', 'url']);

        return view('admin/actualites/supprimer', [
            'titre'     => 'Supprimer l\'actualité',
            'actualite' => $this->trouverOuEchouer($id),
        ]);
    }

    /**
     * Supprime définitivement une actualité.
     *
     * @param int $id Identifiant de l'actualité.
     *
     * @return RedirectResponse
     */
    public function supprimer(int $id): RedirectResponse
    {
        $modele = new ActualiteModel();
        $this->trouverOuEchouer($id);
        $modele->delete($id);

        return redirect()->to(site_url('admin/actualites'))
            ->with('succes', 'Actualité supprimée.');
    }

    /**
     * Récupère les champs autorisés depuis la requête POST.
     *
     * @return array<string, string|null>
     */
    private function donneesSaisies(): array
    {
        return [
            'titre'            => (string) $this->request->getPost('titre'),
            'extrait'          => (string) $this->request->getPost('extrait'),
            'contenu'          => (string) $this->request->getPost('contenu'),
            'date_publication' => (string) $this->request->getPost('date_publication'),
        ];
    }

    /**
     * Charge une actualité ou déclenche une erreur 404.
     *
     * @param int $id Identifiant de l'actualité.
     *
     * @return array<string, mixed>
     */
    private function trouverOuEchouer(int $id): array
    {
        $actualite = (new ActualiteModel())->find($id);

        if ($actualite === null) {
            throw PageNotFoundException::forPageNotFound('Actualité introuvable.');
        }

        return (array) $actualite;
    }
}
