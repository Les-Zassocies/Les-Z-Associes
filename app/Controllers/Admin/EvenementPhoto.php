<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EvenementModel;
use App\Models\PhotoEvenementModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Photos du compte rendu d'un événement, depuis l'administration (KAN-31).
 */
class EvenementPhoto extends BaseController
{
    /**
     * Dossier de stockage, relatif à la racine publique.
     */
    private const DOSSIER = 'assets/uploads/evenements';

    private const REGLES = [
        'photos' => [
            'rules'  => 'uploaded[photos]|is_image[photos]|mime_in[photos,image/jpg,image/jpeg,image/png,image/webp]|ext_in[photos,jpg,jpeg,png,webp]|max_size[photos,3072]',
            'errors' => [
                'uploaded' => 'Choisissez au moins une photo.',
                'is_image' => 'Le fichier doit être une image.',
                'mime_in'  => 'Les formats acceptés sont JPG, PNG et WEBP.',
                'ext_in'   => 'Les formats acceptés sont JPG, PNG et WEBP.',
                'max_size' => 'Chaque photo doit faire 3 Mo au maximum.',
            ],
        ],
        'description' => [
            'rules'  => 'permit_empty|string|max_length[255]',
            'errors' => ['max_length' => 'La description ne doit pas dépasser 255 caractères.'],
        ],
    ];

    protected $helpers = ['url', 'form'];

    public function gerer(int $idEvenement): string
    {
        $evenement = $this->trouverOuEchouer($idEvenement);

        return view('admin/evenements/photos', [
            'titre'     => 'Photos — ' . $evenement['titre'],
            'evenement' => $evenement,
            'photos'    => (new PhotoEvenementModel())->pourEvenement($idEvenement),
        ]);
    }

    public function televerser(int $idEvenement): RedirectResponse
    {
        $this->trouverOuEchouer($idEvenement);
        $retour = redirect()->to(site_url('admin/evenements/' . $idEvenement . '/photos'));

        if (! $this->validate(self::REGLES)) {
            return $retour->with('errors', $this->validator->getErrors());
        }

        /** @var IncomingRequest $requete */
        $requete     = $this->request;
        $description = trim((string) $requete->getPost('description'));
        $modele      = new PhotoEvenementModel();

        foreach ($requete->getFileMultiple('photos') ?? [] as $fichier) {
            $nom = $fichier->getRandomName();
            $fichier->move(FCPATH . self::DOSSIER, $nom);

            $modele->insert([
                'evenement_id' => $idEvenement,
                'chemin'       => self::DOSSIER . '/' . $nom,
                'description'  => $description !== '' ? $description : null,
            ]);
        }

        return $retour->with('succes', 'Photos ajoutées.');
    }

    public function supprimer(int $idEvenement, int $idPhoto): RedirectResponse
    {
        $modele = new PhotoEvenementModel();
        $photo  = $modele->find($idPhoto);

        if (! is_array($photo) || (int) $photo['evenement_id'] !== $idEvenement) {
            throw PageNotFoundException::forPageNotFound('Photo introuvable.');
        }

        $modele->supprimerAvecFichier($photo);

        return redirect()->to(site_url('admin/evenements/' . $idEvenement . '/photos'))->with('succes', 'Photo supprimée.');
    }

    /**
     * @return array<string, mixed>
     */
    private function trouverOuEchouer(int $idEvenement): array
    {
        $evenement = (new EvenementModel())->find($idEvenement);

        if ($evenement === null) {
            throw PageNotFoundException::forPageNotFound('Événement introuvable.');
        }

        return (array) $evenement;
    }
}
