<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Photos du compte rendu d'un événement (KAN-31).
 */
class PhotoEvenementModel extends Model
{
    protected $table         = 'photos_evenements';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['evenement_id', 'chemin', 'description'];
    protected $useTimestamps = true;

    /**
     * Photos d'un événement, dans l'ordre d'ajout.
     *
     * @return list<array<string, mixed>>
     */
    public function pourEvenement(int $idEvenement): array
    {
        return $this->where('evenement_id', $idEvenement)->orderBy('id')->findAll();
    }

    /**
     * Supprime une photo et son fichier.
     *
     * @param array<string, mixed> $photo
     */
    public function supprimerAvecFichier(array $photo): void
    {
        $fichier = FCPATH . $photo['chemin'];

        if (is_file($fichier)) {
            unlink($fichier);
        }

        $this->delete($photo['id']);
    }
}
