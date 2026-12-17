<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MissionModel;
use App\Models\PhotoModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Gestion des photos par mission depuis l'administration (KAN-37).
 *
 * Permet de téléverser une ou plusieurs photos et de les rattacher à une
 * mission, et de supprimer une photo. Les fichiers sont validés (image,
 * taille max) puis stockés sous public/assets/uploads/missions.
 */
class MissionPhoto extends BaseController
{
    /**
     * Dossier de stockage des photos, relatif à la racine publique.
     */
    private const DOSSIER = 'assets/uploads/missions';

    /**
     * Liste des missions, avec accès à la gestion des photos de chacune.
     *
     * @return string
     */
    public function index(): string
    {
        helper('url');

        return view('admin/missions/index', [
            'titre'    => 'Photos des missions',
            'missions' => (new MissionModel())->orderBy('titre')->findAll(),
        ]);
    }

    /**
     * Galerie d'une mission et formulaire d'ajout.
     *
     * @param int $idMission Identifiant de la mission.
     *
     * @return string
     */
    public function gerer(int $idMission): string
    {
        helper(['form', 'url']);

        $mission = $this->trouverMission($idMission);

        return view('admin/missions/photos', [
            'titre'   => 'Photos — ' . $mission['titre'],
            'mission' => $mission,
            'photos'  => (new PhotoModel())->pourMission($idMission),
        ]);
    }

    /**
     * Téléverse et rattache une ou plusieurs photos à la mission.
     *
     * @param int $idMission Identifiant de la mission.
     *
     * @return RedirectResponse
     */
    public function televerser(int $idMission): RedirectResponse
    {
        $this->trouverMission($idMission);

        $requete = $this->request;
        if (! $requete instanceof IncomingRequest) {
            return redirect()->to(site_url('admin/missions'));
        }

        $regles = [
            'photos' => [
                'uploaded[photos]',
                'is_image[photos]',
                'mime_in[photos,image/jpg,image/jpeg,image/png,image/webp]',
                'ext_in[photos,jpg,jpeg,png,webp]',
                'max_size[photos,3072]',
            ],
            'description' => [
                'rules'  => 'permit_empty|string|max_length[255]',
                'errors' => ['max_length' => 'La description ne doit pas dépasser 255 caractères.'],
            ],
        ];

        if (! $this->validate($regles)) {
            $erreurs = $this->validator !== null ? $this->validator->getErrors() : [];

            return redirect()->back()->with('errors', $erreurs);
        }

        $dossier = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . self::DOSSIER;
        if (! is_dir($dossier)) {
            mkdir($dossier, 0755, true);
        }

        $photos      = new PhotoModel();
        $nombre      = 0;
        $description = $requete->getPost('description');
        $description = is_string($description) ? trim($description) : '';

        foreach ($requete->getFileMultiple('photos') ?? [] as $fichier) {
            if (! $fichier instanceof UploadedFile || ! $fichier->isValid() || $fichier->hasMoved()) {
                continue;
            }

            $nomOriginal = $fichier->getClientName();
            $nouveauNom  = $fichier->getRandomName();
            $fichier->move($dossier, $nouveauNom);

            $photos->insert([
                'mission_id'   => $idMission,
                'chemin'       => self::DOSSIER . '/' . $nouveauNom,
                'nom_original' => $nomOriginal,
                'description'  => $description !== '' ? $description : null,
            ]);
            $nombre++;
        }

        return redirect()->to(site_url('admin/missions/' . $idMission . '/photos'))
            ->with('succes', $nombre > 1 ? $nombre . ' photos ajoutées.' : 'Photo ajoutée.');
    }

    /**
     * Supprime une photo (fichier + enregistrement).
     *
     * @param int $idMission Identifiant de la mission (pour la redirection).
     * @param int $idPhoto   Identifiant de la photo.
     *
     * @return RedirectResponse
     */
    public function supprimer(int $idMission, int $idPhoto): RedirectResponse
    {
        $modele = new PhotoModel();
        $photo  = $modele->find($idPhoto);

        if ($photo === null || (int) $photo['mission_id'] !== $idMission) {
            throw PageNotFoundException::forPageNotFound('Photo introuvable.');
        }

        $chemin = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . $photo['chemin'];
        if (is_file($chemin)) {
            unlink($chemin);
        }

        $modele->delete($idPhoto);

        return redirect()->to(site_url('admin/missions/' . $idMission . '/photos'))
            ->with('succes', 'Photo supprimée.');
    }

    /**
     * Charge une mission ou déclenche une erreur 404.
     *
     * @param int $idMission Identifiant de la mission.
     *
     * @return array<string, mixed>
     */
    private function trouverMission(int $idMission): array
    {
        $mission = (new MissionModel())->find($idMission);

        if ($mission === null) {
            throw PageNotFoundException::forPageNotFound('Mission introuvable.');
        }

        return (array) $mission;
    }
}
