<?php

namespace App\Controllers;

use App\Models\DonModel;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Association;

/**
 * Page « Faire un don » et enregistrement des dons (KAN-48, KAN-49).
 *
 * Aucun paiement n'est traité : le don est enregistré comme intention (statut « promesse »)
 * et l'association recontacte le donateur. Le paiement en ligne reste à décider (KAN-50).
 */
class Don extends BaseController
{
    /** Montants proposés, en euros. Un montant libre reste possible. */
    private const MONTANTS = [10, 20, 50, 100];

    /** Étape du formulaire où se trouve chaque champ, pour reprendre au bon endroit après une erreur. */
    private const ETAPES = ['montant' => 1, 'prenom' => 2, 'nom' => 2, 'email' => 2, 'consentement' => 3];

    protected $helpers = ['url', 'form'];

    public function index(): string
    {
        $erreurs = session('erreurs') ?? [];
        $merci   = session('don_ok');

        // Reprend à la première étape en erreur
        $etape = $erreurs === []
            ? 1
            : min(array_map(static fn (string $champ): int => self::ETAPES[$champ] ?? 1, array_keys($erreurs)));

        return view('pages/don', [
            'title'       => 'Faire un don',
            'description' => 'Soutenir financièrement les actions de l’association Les Z’Associés, au Havre.',
            'montants'    => self::MONTANTS,
            'lienCagnotte' => config(Association::class)->lienCagnotte,
            'minEuros'    => DonModel::MONTANT_MIN / 100,
            'maxEuros'    => DonModel::MONTANT_MAX / 100,
            'erreurs'     => $erreurs,
            'merci'       => $merci,
            'etape'       => $etape,
        ]);
    }

    public function enregistrer(): RedirectResponse
    {
        $modele = new DonModel();
        $don    = [];

        foreach (['prenom', 'nom', 'email'] as $champ) {
            $valeur       = $this->request->getPost($champ);
            $don[$champ]  = is_string($valeur) ? trim($valeur) : '';
        }

        $choix = $this->request->getPost('montant_choix');
        $choix = is_string($choix) ? $choix : '';
        $libre = $this->request->getPost('montant_libre');
        $libre = is_string($libre) ? trim($libre) : '';

        // Un montant prédéfini doit faire partie de la liste ; sinon seul le montant libre est accepté
        $saisie = match (true) {
            $choix === 'libre'                                          => $libre,
            in_array($choix, array_map('strval', self::MONTANTS), true) => $choix,
            default                                                     => '',
        };
        $centimes                = $saisie === '' ? null : DonModel::enCentimes($saisie);
        $don['montant_centimes'] = $centimes ?? 0;
        $don['statut']           = 'promesse';

        $erreurs = [];
        if ($saisie !== '' && $centimes === null) {
            $erreurs['montant'] = 'Le montant n’est pas valide : indiquez un nombre, par exemple 35 ou 12,50.';
        }
        if ($this->request->getPost('consentement') !== '1') {
            $erreurs['consentement'] = 'Votre accord est nécessaire pour enregistrer votre don.';
        }

        // validate() d'abord : les erreurs des champs sont signalées même sans l'accord
        if (! $modele->validate($don)) {
            // Une erreur de format du montant a déjà été signalée plus haut : on la conserve
            $erreurs += $this->champsDon($modele->errors());
        }

        if ($erreurs !== []) {
            return redirect()->to(site_url('don') . '#don-formulaire')->withInput()->with('erreurs', $erreurs);
        }

        $modele->insert($don);

        return redirect()->to(site_url('don') . '#don-formulaire')->with('don_ok', [
            'prenom'  => $don['prenom'],
            'montant' => DonModel::formater($don['montant_centimes']),
        ]);
    }

    /**
     * Renomme l'erreur du montant (stocké en centimes) pour l'afficher sous le champ « montant ».
     *
     * @param array<string, string> $erreurs
     *
     * @return array<string, string>
     */
    private function champsDon(array $erreurs): array
    {
        if (isset($erreurs['montant_centimes'])) {
            $erreurs['montant'] = $erreurs['montant_centimes'];
            unset($erreurs['montant_centimes']);
        }

        return $erreurs;
    }
}
