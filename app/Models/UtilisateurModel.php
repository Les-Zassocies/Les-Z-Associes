<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modèle des utilisateurs de l'espace d'administration (KAN-35).
 *
 * Le mot de passe est automatiquement haché (password_hash) avant insertion
 * ou mise à jour, et vérifié via password_verify().
 */
class UtilisateurModel extends Model
{
    protected $table         = 'utilisateur';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['identifiant', 'mot_de_passe', 'nom'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Règles de validation (mécanisme CI4).
    protected $validationRules = [
        'identifiant'  => 'required|min_length[3]|max_length[100]|is_unique[utilisateur.identifiant,id,{id}]',
        'mot_de_passe' => 'required|min_length[8]',
        'nom'          => 'permit_empty|max_length[100]',
    ];

    protected $validationMessages = [
        'identifiant' => [
            'required'  => "L'identifiant est obligatoire.",
            'is_unique' => 'Cet identifiant est déjà utilisé.',
        ],
        'mot_de_passe' => [
            'required'   => 'Le mot de passe est obligatoire.',
            'min_length' => 'Le mot de passe doit contenir au moins 8 caractères.',
        ],
    ];

    // Hachage automatique du mot de passe avant écriture en base.
    protected $beforeInsert = ['hacherMotDePasse'];
    protected $beforeUpdate = ['hacherMotDePasse'];

    /**
     * Hache le mot de passe présent dans les données avant insertion/màj.
     *
     * @param array $data Données passées au Query Builder par le modèle.
     *
     * @return array
     */
    protected function hacherMotDePasse(array $data): array
    {
        if (! isset($data['data']['mot_de_passe'])) {
            return $data;
        }

        $data['data']['mot_de_passe'] = password_hash(
            $data['data']['mot_de_passe'],
            PASSWORD_DEFAULT
        );

        return $data;
    }

    /**
     * Vérifie un couple identifiant / mot de passe.
     *
     * @param string $identifiant Identifiant saisi.
     * @param string $motDePasse  Mot de passe en clair saisi.
     *
     * @return array|null L'utilisateur (sans le hash) si valide, sinon null.
     */
    public function verifierIdentifiants(string $identifiant, string $motDePasse): ?array
    {
        $utilisateur = $this->where('identifiant', $identifiant)->first();

        if ($utilisateur === null) {
            return null;
        }

        if (! password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            return null;
        }

        unset($utilisateur['mot_de_passe']);

        return $utilisateur;
    }
}
