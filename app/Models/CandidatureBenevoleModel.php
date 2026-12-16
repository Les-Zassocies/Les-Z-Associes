<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Candidatures pour devenir bénévole de l'association (KAN-47).
 *
 * Le champ consentement_photos enregistre l'accord (ou le refus) du candidat
 * à la diffusion des photographies sur lesquelles il pourrait apparaître.
 */
class CandidatureBenevoleModel extends Model
{
    protected $table         = 'candidatures_benevoles';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['prenom', 'nom', 'email', 'telephone', 'message', 'consentement_photos'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'prenom'    => 'required|max_length[100]',
        'nom'       => 'required|max_length[100]',
        'email'     => 'required|valid_email|max_length[254]',
        'telephone' => 'permit_empty|regex_match[/^[0-9 +().-]{6,20}$/]',
        'message'   => 'permit_empty|max_length[2000]',
    ];
    protected $validationMessages = [
        'prenom'    => ['required' => 'Indiquez votre prénom.', 'max_length' => 'Le prénom est trop long.'],
        'nom'       => ['required' => 'Indiquez votre nom.', 'max_length' => 'Le nom est trop long.'],
        'email'     => [
            'required'    => 'Indiquez votre adresse e-mail.',
            'valid_email' => 'L’adresse e-mail n’est pas valide.',
            'max_length'  => 'L’adresse e-mail est trop longue.',
        ],
        'telephone' => ['regex_match' => 'Le numéro de téléphone n’est pas valide.'],
        'message'   => ['max_length' => 'Le message ne doit pas dépasser 2000 caractères.'],
    ];

    /**
     * Toutes les candidatures, de la plus récente à la plus ancienne.
     *
     * @return list<array<string, mixed>>
     */
    public function recentes(): array
    {
        return $this->orderBy('created_at', 'DESC')->orderBy('id', 'DESC')->findAll();
    }
}
