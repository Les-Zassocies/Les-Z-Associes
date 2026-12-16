<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Inscriptions aux événements.
 */
class InscriptionModel extends Model
{
    protected $table         = 'inscriptions_evenements';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['evenement_id', 'prenom', 'nom', 'email'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'prenom' => 'required|max_length[100]',
        'nom'    => 'required|max_length[100]',
        'email'  => 'required|valid_email|max_length[254]',
    ];
    protected $validationMessages = [
        'prenom' => ['required' => 'Indiquez votre prénom.', 'max_length' => 'Le prénom est trop long.'],
        'nom'    => ['required' => 'Indiquez votre nom.', 'max_length' => 'Le nom est trop long.'],
        'email'  => [
            'required'    => 'Indiquez votre adresse e-mail.',
            'valid_email' => 'L’adresse e-mail n’est pas valide.',
            'max_length'  => 'L’adresse e-mail est trop longue.',
        ],
    ];

    /**
     * Enregistre une inscription déjà validée ; sans effet si l'adresse est déjà inscrite.
     *
     * @param array<string, int|string> $inscription
     */
    public function inscrire(array $inscription): void
    {
        $dejaInscrit = $this->where('evenement_id', $inscription['evenement_id'])
            ->where('email', $inscription['email'])
            ->countAllResults() > 0;

        if (! $dejaInscrit) {
            $this->insert($inscription);
        }
    }

    /**
     * Inscriptions à un événement, dans l'ordre d'arrivée.
     *
     * @return list<array<string, mixed>>
     */
    public function listerPour(int $idEvenement): array
    {
        return $this->where('evenement_id', $idEvenement)->orderBy('created_at')->orderBy('id')->findAll();
    }
}
