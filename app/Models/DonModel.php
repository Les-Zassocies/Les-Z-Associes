<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Dons faits par les visiteurs (KAN-49).
 *
 * Un don est une intention enregistrée, sans paiement en ligne : voir le statut « promesse ».
 */
class DonModel extends Model
{
    /** Montant minimum d'un don, en centimes (1 €). */
    public const MONTANT_MIN = 100;

    /** Montant maximum d'un don, en centimes (10 000 €). */
    public const MONTANT_MAX = 1000000;

    protected $table         = 'dons';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['prenom', 'nom', 'email', 'montant_centimes', 'statut'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'prenom'           => 'required|max_length[100]',
        'nom'              => 'required|max_length[100]',
        'email'            => 'required|valid_email|max_length[254]',
        'montant_centimes' => 'required|is_natural|greater_than_equal_to[100]|less_than_equal_to[1000000]',
    ];
    protected $validationMessages = [
        'prenom'           => ['required' => 'Indiquez votre prénom.', 'max_length' => 'Le prénom est trop long.'],
        'nom'              => ['required' => 'Indiquez votre nom.', 'max_length' => 'Le nom est trop long.'],
        'email'            => [
            'required'    => 'Indiquez votre adresse e-mail.',
            'valid_email' => 'L’adresse e-mail n’est pas valide.',
            'max_length'  => 'L’adresse e-mail est trop longue.',
        ],
        'montant_centimes' => [
            'required'                 => 'Choisissez un montant.',
            'is_natural'               => 'Le montant n’est pas valide.',
            'greater_than_equal_to'    => 'Le montant minimum est de 1 €.',
            'less_than_equal_to'       => 'Le montant maximum est de 10 000 €.',
        ],
    ];

    /**
     * Convertit un montant saisi en euros (« 25 », « 12,50 », « 7.5 ») en centimes.
     *
     * @return int|null null si la saisie n'est pas un montant valide
     */
    public static function enCentimes(string $saisie): ?int
    {
        $saisie = str_replace([' ', "\u{202F}", "\u{00A0}", '€'], '', $saisie);
        $saisie = str_replace(',', '.', $saisie);

        if (preg_match('/^\d{1,5}(\.\d{1,2})?$/', $saisie) !== 1) {
            return null;
        }

        return (int) round(((float) $saisie) * 100);
    }

    /**
     * Affiche un montant en centimes pour le visiteur (« 12,50 € », « 50 € »).
     */
    public static function formater(int $centimes): string
    {
        $euros = $centimes / 100;

        return ($centimes % 100 === 0 ? number_format($euros, 0, ',', ' ') : number_format($euros, 2, ',', ' ')) . ' €';
    }
}
