<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EvenementModel;
use App\Models\PhotoEvenementModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Gestion des événements dans l'espace d'administration (KAN-38).
 *
 * CRUD complet : liste, création, modification et suppression. Les
 * opérations de modification se font en POST ; la validation est portée
 * par EvenementModel. Les événements écrits ici alimentent la même table
 * « evenements » que les pages publiques (accueil, calendrier).
 */
class Evenement extends BaseController
{
    /**
     * Liste paginée des événements, du plus proche au plus ancien.
     */
    public function index(): string
    {
        helper('url');

        $modele = new EvenementModel();

        return view('admin/evenements/index', [
            'titre'      => 'Événements',
            'evenements' => $modele->orderBy('date_evenement', 'DESC')
                ->orderBy('id', 'DESC')
                ->paginate(10),
            'pager'      => $modele->pager,
        ]);
    }

    /**
     * Formulaire de création.
     */
    public function ajouter(): string
    {
        helper(['form', 'url']);

        return view('admin/evenements/form', [
            'titre'     => 'Nouvel événement',
            'mode'      => 'ajout',
            'evenement' => null,
            'action'    => site_url('admin/evenements/ajouter'),
        ]);
    }

    /**
     * Enregistre un nouvel événement.
     */
    public function creer(): RedirectResponse
    {
        $modele = new EvenementModel();

        if (! $modele->insert($this->donneesSaisies())) {
            return redirect()->back()->withInput()
                ->with('errors', $modele->errors());
        }

        return redirect()->to(site_url('admin/evenements'))
            ->with('succes', 'Événement créé.');
    }

    /**
     * Formulaire de modification.
     *
     * @param int $id Identifiant de l'événement.
     */
    public function modifier(int $id): string
    {
        helper(['form', 'url']);

        return view('admin/evenements/form', [
            'titre'     => 'Modifier l\'événement',
            'mode'      => 'modification',
            'evenement' => $this->trouverOuEchouer($id),
            'action'    => site_url('admin/evenements/' . $id . '/modifier'),
        ]);
    }

    /**
     * Met à jour un événement existant.
     *
     * @param int $id Identifiant de l'événement.
     */
    public function mettreAJour(int $id): RedirectResponse
    {
        $modele = new EvenementModel();
        $this->trouverOuEchouer($id);

        if (! $modele->update($id, $this->donneesSaisies())) {
            return redirect()->back()->withInput()
                ->with('errors', $modele->errors());
        }

        return redirect()->to(site_url('admin/evenements'))
            ->with('succes', 'Événement mis à jour.');
    }

    /**
     * Page de confirmation avant suppression.
     *
     * @param int $id Identifiant de l'événement.
     */
    public function confirmerSuppression(int $id): string
    {
        helper(['form', 'url']);

        return view('admin/evenements/supprimer', [
            'titre'     => 'Supprimer l\'événement',
            'evenement' => $this->trouverOuEchouer($id),
        ]);
    }

    /**
     * Supprime définitivement un événement.
     *
     * @param int $id Identifiant de l'événement.
     */
    public function supprimer(int $id): RedirectResponse
    {
        $modele = new EvenementModel();
        $this->trouverOuEchouer($id);

        // Les fichiers des photos ne doivent pas rester en ligne (KAN-31)
        $photoModel = new PhotoEvenementModel();

        foreach ($photoModel->pourEvenement($id) as $photo) {
            $photoModel->supprimerAvecFichier($photo);
        }

        $modele->delete($id);

        return redirect()->to(site_url('admin/evenements'))
            ->with('succes', 'Événement supprimé.');
    }

    /**
     * Récupère les champs autorisés depuis la requête POST.
     *
     * @return array<string, string>
     */
    private function donneesSaisies(): array
    {
        return [
            'titre'          => (string) $this->request->getPost('titre'),
            'resume'         => (string) $this->request->getPost('resume'),
            'date_evenement' => (string) $this->request->getPost('date_evenement'),
            'compte_rendu'   => trim((string) $this->request->getPost('compte_rendu')),
        ];
    }

    /**
     * Charge un événement ou déclenche une erreur 404.
     *
     * @param int $id Identifiant de l'événement.
     *
     * @return array<string, mixed>
     */
    private function trouverOuEchouer(int $id): array
    {
        $evenement = (new EvenementModel())->find($id);

        if ($evenement === null) {
            throw PageNotFoundException::forPageNotFound('Événement introuvable.');
        }

        return (array) $evenement;
    }
}
