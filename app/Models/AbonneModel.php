<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Inscrits à la newsletter.
 */
class AbonneModel extends Model
{
    protected $table         = 'abonnes_newsletter';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['email'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'email' => 'required|valid_email|max_length[254]',
    ];
    protected $validationMessages = [
        'email' => [
            'required'    => 'Indiquez votre adresse e-mail.',
            'valid_email' => 'L’adresse e-mail n’est pas valide.',
            'max_length'  => 'L’adresse e-mail est trop longue.',
        ],
    ];

    /**
     * Inscrit une adresse déjà validée ; sans effet si elle l'est déjà.
     */
    public function inscrire(string $email): void
    {
        if ($this->where('email', $email)->countAllResults() === 0) {
            $this->insert(['email' => $email]);
        }
    }

    /**
     * Supprime l'adresse de la liste (RGPD) ; sans effet si elle est absente.
     */
    public function desinscrire(string $email): void
    {
        $this->where('email', $email)->delete();
    }

    /**
     * Tous les inscrits, du plus récent au plus ancien.
     *
     * @return list<array<string, mixed>>
     */
    public function recents(): array
    {
        return $this->orderBy('created_at', 'DESC')->orderBy('id', 'DESC')->findAll();
    }
}
