<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContenuModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Édition des textes du site depuis l'espace d'administration (KAN-38).
 *
 * L'administration modifie la valeur de blocs de texte identifiés par une
 * clé stable (table « contenus »). Les clés et libellés sont fixés par le
 * seeder : seules les valeurs sont modifiables, en POST et avec validation.
 * Les pages publiques lisent ces textes immédiatement après enregistrement.
 */
class Contenu extends BaseController
{
    /**
     * Liste des textes éditables.
     */
    public function index(): string
    {
        helper('url');

        return view('admin/textes/index', [
            'titre'    => 'Textes du site',
            'contenus' => (new ContenuModel())->orderBy('libelle')->findAll(),
        ]);
    }

    /**
     * Formulaire de modification d'un texte.
     *
     * @param int $id Identifiant du contenu.
     */
    public function modifier(int $id): string
    {
        helper(['form', 'url']);

        return view('admin/textes/form', [
            'titre'   => 'Modifier un texte',
            'contenu' => $this->trouverOuEchouer($id),
            'action'  => site_url('admin/textes/' . $id . '/modifier'),
        ]);
    }

    /**
     * Enregistre la nouvelle valeur d'un texte.
     *
     * @param int $id Identifiant du contenu.
     */
    public function mettreAJour(int $id): RedirectResponse
    {
        $this->trouverOuEchouer($id);
        $modele = new ContenuModel();

        $valeurs = ['valeur' => (string) $this->request->getPost('valeur')];

        if (! $modele->update($id, $valeurs)) {
            return redirect()->back()->withInput()
                ->with('errors', $modele->errors());
        }

        return redirect()->to(site_url('admin/textes'))
            ->with('succes', 'Texte mis à jour.');
    }

    /**
     * Charge un contenu ou déclenche une erreur 404.
     *
     * @param int $id Identifiant du contenu.
     *
     * @return array<string, mixed>
     */
    private function trouverOuEchouer(int $id): array
    {
        $contenu = (new ContenuModel())->find($id);

        if ($contenu === null) {
            throw PageNotFoundException::forPageNotFound('Texte introuvable.');
        }

        return (array) $contenu;
    }
}
